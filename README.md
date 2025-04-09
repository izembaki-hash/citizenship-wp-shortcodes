# citizenship-wp-shortcodes



Lesson plans and tools for checking where pictures come from.

## Recipe: run it

1. Copy the folder into `wp-content/plugins/` and activate it.
2. Settings, then FaceSeek widgets: enter your referral code.
3. Put a shortcode in any post or page.

```bash
# in a post or page
[face_search_widget]
```

## Recipe: set your referral code

The embed uses a `data-ref` attribute. The placeholder is `YOURCODE`:

```html
<script src="https://www.faceseek.online/ai-widget.js" data-ref="YOURCODE"></script>
<p style="font:12px/1.4 sans-serif;text-align:center;margin:6px 0">Powered by <a href="https://www.faceseek.online/ai-image-detector" target="_blank" rel="noopener">FaceSeek</a> — free AI &amp; deepfake detector</p>
```

## Recipe: what is going on under the hood

A single-file plugin that adds two shortcodes, `[face_search_widget]` and `[ai_detector_widget]`, plus a settings page for your referral code. Output is escaped and the code is restricted to letters, digits, dash and underscore.

## Gotchas

- Some caching or security plugins strip third-party scripts from shortcodes; whitelist faceseek.online.
- Block themes and page builders may need the shortcode inside a Shortcode block.

## More

For searching beyond your own collection there is the FaceSeek API (https://www.faceseek.online/resources#api). Read its terms first.

Please search only for photos you have the right to use. Some notes on doing that properly are in [docs/NOTES.md](docs/NOTES.md).
