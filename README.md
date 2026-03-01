# JW Events Plugin

Custom WordPress plugin for managing events with RSVP functionality.

## Features

- **Custom Post Type:** Event  
- **Custom Taxonomy:** Event Type  
- **Meta Boxes:** Event Date, Location, RSVP Count  
- **Front-End Templates:** Single Event & Event Archive  
- **Shortcodes:**
  - `[jw_events number="5"]` — List events  
  - `[jw_events_filter]` — List + filter events by Event Type  
  - `[jw_event_type_filter]` — Dropdown filter for Event Types  
- **RSVP Button** with Ajax support  
- **REST API** support for Event data  
- **Localization ready** (`languages/jw-events.pot`)  
- **Admin list view columns:** Date, Location, RSVP  
- **Security:** Nonce verification, input sanitization  
- **Enqueued CSS & JS** for styling and RSVP interactions  

---

## Installation

Follow these steps to install and activate the JW Events Plugin:

1. **Download the plugin**  
   - If you downloaded it from GitHub, unzip the folder if necessary.

2. **Copy the plugin to WordPress**  
   - Copy the entire `jw-events` folder into your WordPress installation:  



3. **Activate the plugin**  
- Go to your WordPress Admin Panel → **Plugins → Installed Plugins**  
- Find **JW Events Plugin** in the list  
- Click **Activate**

4. **Check plugin templates**  
- The plugin includes built-in templates (`single-event.php` and `archive-event.php`)  
- If your theme has its own templates for events, those will override the plugin templates  
- Otherwise, the plugin templates will be used automatically  

---

## Quick Start – How to Test

### 1️⃣ Add Event Types (Optional)
1. Go to **Events → Event Types**  
2. Add a few types (e.g., Conference, Workshop, Webinar)  

### 2️⃣ Add Sample Events
1. Go to **Events → Add New**  
2. Fill in Title, Description, Date, Location  
3. Assign an Event Type  
4. Click **Publish**  
5. Repeat to create multiple events  

### 3️⃣ Display Events on a Page
1. Go to **Pages → Add New**  
2. Add a page title (e.g., "Events Demo")  
3. Insert one of these shortcodes:

- Basic Event List:
[jw_events number="5"]
- Event List with Filter:
[jw_events_filter]
- Event Type Dropdown:
[jw_event_type_filter]


4. Click **Publish**  
5. Visit the page → You should see a styled event list with plugin CSS applied  

### 4️⃣ Test RSVP Functionality
1. Open a single event page  
2. Click **RSVP button**  
3. RSVP count should increase via Ajax without page reload  

---

## REST API

Event CPT and meta fields are exposed via REST API:  

**Meta fields available in API response:**  
- `_jw_event_date`  
- `_jw_event_location`  
- `_jw_event_rsvp`  

---

## Localization

- Language files are in `languages/jw-events.pot`  
- Use `__()` and `_e()` for translations

---

## Security

- Nonce verification for RSVP actions  
- Input sanitization for all user-submitted data