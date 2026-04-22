/** @type {import('tailwindcss').Config} */
export default {
	content: [
		'./*.php',
		'./inc/**/*.php',
		'./template-parts/**/*.php',
		'./templates/**/*.php',
		'./resources/js/**/*.js',
	],
	theme: {
		screens: {
			'md': '768px',   // планшет
			'lg': '1366px',  // десктоп
			'xl': '1920px',  // широкий
		},
		container: {
			center: true,
			padding: {
				DEFAULT: '16px',
				md: '20px',
				lg: '24px',
				xl: '0px',
			},
			screens: {
				md: '728px',
				lg: '1248px',
				xl: '1680px',
			},
		},
		extend: {
			colors: {
				red: '#CA003D',
				black: '#2C2C2C',
                white: '#FFFFFF',
				blue: '#0D2C41',
                darkblue: '#002137',
                bg: '#EDEDED',
			},
			spacing: {
				13: '52px',
				14: '56px',
				15: '60px',
			},
		},
	},
	plugins: [],
};
