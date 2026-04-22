# Stashevsky Art Gallery Theme

Custom WordPress theme built from a landing page.

## Features
- **ACF Pro Integration**: Uses ACF Repeaters for sections and events.
- **ACF JSON**: Automatic synchronization of field groups (located in `/acf-json`).
- **Options Page**: Centralized settings for Header, Contacts, and Modal content.
- **Tailwind CSS**: Uses Tailwind via CDN (as per original design).
- **Responsive**: Maintains the original grid and flex layouts.

## Setup Instructions
1. Install and activate **Advanced Custom Fields Pro**.
2. Activate this theme in **Appearance > Themes**.
3. Go to **Settings > Reading** and set a static front page.
4. Go to **Theme Settings** in the sidebar to configure the header subtitle, contact info, and events.
5. Edit your **Front Page** to add sections (Mission, Exhibitions, etc.) using the Page Sections repeater.

## ACF Fields Breakdown
- **Theme Settings**:
    - Header Subtitle
    - Contact Details (Address, Hours, Email, Phone, Socials)
    - Modal Content & Events Repeater
- **Front Page**:
    - Sections Repeater (Title, Subtitle, Description, Image, Orientation)
