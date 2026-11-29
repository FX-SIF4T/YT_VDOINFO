# YT VDO INFO

A lightweight YouTube video information viewer and JSON API built with PHP. It uses the iOS-inspired interface in `api/yt-info.php` and fetches video details from the Mattw.io YouTube API.

## Features

- Responsive, iOS-inspired interface
- Automatic light and dark mode
- Video title, channel, publishing date, and description
- Thumbnail, duration, definition, view count, and comment count
- JSON API response for YouTube links
- Single-file PHP implementation

## Live Usage

Open the deployed website and paste a YouTube link:

```text
https://your-domain.com/
```

Supported link formats include:

- `https://www.youtube.com/watch?v=VIDEO_ID`
- `https://youtu.be/VIDEO_ID`

To retrieve JSON directly:

```text
https://your-domain.com/?url=https%3A%2F%2Fyoutu.be%2FVIDEO_ID
```

Replace `VIDEO_ID` with an actual 11-character YouTube video ID.

## Local Development

Requirements:

- PHP 8.0 or newer
- Outbound HTTPS access (`allow_url_fopen` enabled)

Run locally from the project root:

```bash
php -S localhost:8000 api/yt-info.php
```

Then open `http://localhost:8000`.

## Vercel Deployment

The repository includes `vercel.json` for deployment with the community-maintained `vercel-php` runtime:

```json
{
  "functions": {
    "api/*.php": {
      "runtime": "vercel-php@0.9.0"
    }
  },
  "routes": [
    {
      "src": "/(.*)",
      "dest": "/api/yt-info.php"
    }
  ]
}
```

`api/yt-info.php` is the website and API entry point. After importing the repository into Vercel, deploy it normally from the project dashboard or with the Vercel CLI.

> Vercel does not provide native PHP support. `vercel-php` is a community-maintained runtime, so its availability and behavior depend on the runtime package.

## API Parameters

| Parameter | Required | Description |
| --- | --- | --- |
| `url` | Yes | YouTube URL to analyze |

Example:

```bash
curl "https://your-domain.com/?url=https%3A%2F%2Fyoutu.be%2FdQw4w9WgXcQ"
```

Without a `url` parameter, the application displays the web interface.

## Third-Party Data

Video information depends on `https://ytapi.apps.mattw.io/`. Availability, rate limits, and returned fields are controlled by that service.

## Project Structure

```text
.
├── api/
│   └── yt-info.php
├── vercel.json
└── README.md
```

## Author

**FX-SIFAT — Design & Development**
