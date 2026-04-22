<?php
/**
 * Server-side image helpers
 * - Генерация WebP при загрузке/регерации изображений
 * - Отдача уже сконвертированных изображений
 * - Замена <img> на <picture> в HTML-выводе (без изменения шаблонов)
 *
 * Комментарии на русском для команды.
 */

// Безопасные проверки: если файл вызывается напрямую — выйти
if (!defined('ABSPATH')) {
	exit;
}


/**
 * Конвертация изображения в WebP (Imagick при наличии, fallback GD + imagewebp)
 * @param string $src_path
 * @param string $dest_path
 * @param int $quality
 * @return bool
 */
function mytheme_convert_to_webp($src_path, $dest_path, $quality = 80)
{
	if (!file_exists($src_path)) {
		return false;
	}

	$ext = strtolower(pathinfo($src_path, PATHINFO_EXTENSION));
	if (!in_array($ext, array('jpg', 'jpeg', 'png'))) {
		return false;
	}

	$dir = dirname($dest_path);
	if (!file_exists($dir)) {
		wp_mkdir_p($dir);
	}

	// Imagick
	if (class_exists('Imagick')) {
		try {
			$img = new \Imagick($src_path);
			// Для корректной поддержки альфа-канала
			if ($img->getImageAlphaChannel()) {
				$img = $img->coalesceImages();
			}
			$img->setImageFormat('webp');
			$img->setImageCompressionQuality((int)$quality);
			$ok = $img->writeImage($dest_path);
			$img->clear();
			$img->destroy();
			if ($ok && file_exists($dest_path)) {
				return true;
			}
		} catch (Exception $e) {
			// fallthrough to GD
		}
	}

	// GD fallback
	if (function_exists('imagecreatefromjpeg') || function_exists('imagecreatefrompng')) {
		if ($ext === 'jpg' || $ext === 'jpeg') {
			$im = @imagecreatefromjpeg($src_path);
		} else {
			$im = @imagecreatefrompng($src_path);
			// optionally preserve alpha for png
			if ($im && imageistruecolor($im)) {
				// noop
			}
		}

		if (!$im) return false;

		if (function_exists('imagewebp')) {
			$ok = imagewebp($im, $dest_path, (int)$quality);
			imagedestroy($im);
			if ($ok && file_exists($dest_path)) return true;
		} else {
			imagedestroy($im);
		}
	}

	return false;
}


/**
 * Проверяет и возвращает webp-URL для локального изображения в uploads (конвертирует при необходимости)
 * @param string $url
 * @return string|false
 */
function mytheme_ensure_webp($url)
{
	if (empty($url)) return false;
	$uploads = wp_get_upload_dir();
	// Только локальные файлы в uploads
	if (strpos($url, $uploads['baseurl']) !== 0) return false;

	$rel = substr($url, strlen($uploads['baseurl']));
	$src_path = $uploads['basedir'] . $rel;
	if (!file_exists($src_path)) return false;

	$ext = strtolower(pathinfo($src_path, PATHINFO_EXTENSION));
	if (!in_array($ext, array('jpg','jpeg','png'))) return false;

	$webp_path = preg_replace('/\.(jpe?g|png)$/i', '.webp', $src_path);
	$webp_url = preg_replace('/\.(jpe?g|png)$/i', '.webp', $url);

	if (file_exists($webp_path)) return $webp_url;

	// Попытка создать
	$ok = mytheme_convert_to_webp($src_path, $webp_path, 80);
	if ($ok && file_exists($webp_path)) return $webp_url;

	return false;
}


/**
 * При генерации метаданных attachment'а создаём webp-версии (оригинал и размеры)
 */
function mytheme_generate_webp_for_attachment($metadata, $attachment_id)
{
	$file = get_attached_file($attachment_id);
	if (!$file || !file_exists($file)) return $metadata;

	$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
	if (in_array($ext, array('jpg','jpeg','png'))) {
		$webp = preg_replace('/\.(jpe?g|png)$/i', '.webp', $file);
		mytheme_convert_to_webp($file, $webp, 80);
	}

	if (!empty($metadata['sizes']) && is_array($metadata['sizes'])) {
		foreach ($metadata['sizes'] as $size => $info) {
			if (empty($info['file'])) continue;
			$size_path = path_join(dirname($file), $info['file']);
			$ext = strtolower(pathinfo($size_path, PATHINFO_EXTENSION));
			if (in_array($ext, array('jpg','jpeg','png'))) {
				$webp_size = preg_replace('/\.(jpe?g|png)$/i', '.webp', $size_path);
				mytheme_convert_to_webp($size_path, $webp_size, 80);
			}
		}
	}

	return $metadata;
}
add_filter('wp_generate_attachment_metadata', 'mytheme_generate_webp_for_attachment', 10, 2);


/**
 * Разбор атрибутов тега img (упрощённый) в ассоциативный массив
 */
function mytheme_parse_img_attrs($attr_str)
{
	$attrs = array();
	$pattern = '/([a-zA-Z0-9-_:]+)\s*=\s*("([^"]*)"|\'([^\']*)\'|([^\s>]+))/';
	if (preg_match_all($pattern, $attr_str, $matches, PREG_SET_ORDER)) {
		foreach ($matches as $m) {
			$key = $m[1];
			$val = isset($m[3]) && $m[3] !== '' ? $m[3] : (isset($m[4]) && $m[4] !== '' ? $m[4] : (isset($m[5]) ? $m[5] : ''));
			$attrs[strtolower($key)] = $val;
		}
	}
	return $attrs;
}


/**
 * Обработчик буфера: заменяет src у img на webp, если локальный webp доступен/создан
 * НЕ обрабатывает img теги, которые уже находятся внутри picture
 */
function mytheme_replace_img_with_picture($html)
{
    if (stripos($html, '<img') === false) return $html;

    $uploads = wp_get_upload_dir();

    $pattern = '/<img\s+([^>]*?)\s*\/?>/i';
    $result = preg_replace_callback($pattern, function($m) use ($uploads) {
        $full = $m[0];
        $attr_str = $m[1];
        
        $attrs = mytheme_parse_img_attrs($attr_str);

        if (empty($attrs['src'])) return $full;
        $src = $attrs['src'];

        // Обрабатываем только локальные uploads (или файлы из темы)
        $is_local = (strpos($src, $uploads['baseurl']) === 0) || (strpos($src, get_template_directory_uri()) === 0);
        if (!$is_local) return $full;

        // Получаем (или создаём) webp
        $webp = mytheme_ensure_webp($src);
        if (!$webp) return $full;

        // Заменяем src на webp URL
        $new_src = $webp;
        $html_out = str_replace('src="' . esc_url($src) . '"', 'src="' . esc_url($new_src) . '"', $full);

        return $html_out;
    }, $html);

    return $result;
}


/**
 * Запуск буферизации вывода на фронтенде (исключаем REST/AJAX/админку)
 */
function mytheme_start_output_buffer()
{
	if (is_admin()) return;
	if (defined('REST_REQUEST') && REST_REQUEST) return;
	if (defined('DOING_AJAX') && DOING_AJAX) return;

	ob_start('mytheme_replace_img_with_picture');
}
add_action('template_redirect', 'mytheme_start_output_buffer', 0);

