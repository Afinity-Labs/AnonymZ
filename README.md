# AnonymZ.io

[AnonymZ.io](https://anonymz.io/) hides the original referring page when someone follows a shared link. Shared links redirect immediately. The destination still receives the visitor’s IP address and can use its own cookies or tracking.

Anyone with the shared link can read its destination, including any query parameters. Keep links containing private tokens out of public posts. The application uses no accounts, cookies, or third-party telemetry. Hosting infrastructure may retain operational logs.

## Share a link

1. Paste the destination into the homepage and select **Open destination**. The destination opens in a new tab.
2. Select **Copy link** to share it, or **Preview link** to review the destination on the confirmation page.

Generated links keep the scheme and path separators readable. For example:

```text
https://anonymz.io/?url=https://example.com/
```

Use `/preview?url=` with the same encoded destination to show the confirmation page. Existing links with a plain or percent-encoded destination after `?` also redirect immediately. For new integrations, use `?url=` and encode the whole destination, including embedded `&`, `+`, and `#` characters. Bare hostnames default to HTTPS. AnonymZ preserves the destination host, path, query parameters, and fragment. Use an ASCII hostname or its Punycode form and percent-encode non-ASCII path and query characters.

## Deploy on Apache

Deploy `index.html`, `redirect.php`, `404.html`, `500.html`, and `assets/` to the document root. Keep the repository metadata and deployment configuration outside the web root. Remove any previously deployed `internal/error-webhook.php`.

- **Server with vhost access.** Copy [the Apache vhost example](deploy/anonymz.conf.example) into your Apache site configuration as `anonymz.conf`. Set the hostnames, document root, log paths, and certificate paths for your server. If you change the hostnames, update the blocked service aliases in `redirect.php` as well. The certificate should cover every HTTPS name. Enable Apache’s alias, directory, headers, rewrite, and SSL modules and configure PHP for the HTTPS vhost. Keep your certificate renewal configuration active.
- **Shared hosting.** Deploy [.htaccess](.htaccess) with the runtime files. Enable PHP, `mod_dir`, `mod_headers`, `mod_rewrite`, and the overrides required by the file. Configure HTTPS and the HTTP-to-HTTPS redirect in the hosting panel or at the edge.

The example vhost records request times, methods, paths, protocols, status codes, and response sizes on both ports. It omits query strings, client addresses, and referrer headers. Review any separate Apache, PHP, proxy, CDN, or error logs and set retention to match the service’s privacy policy. Publish and generate links over HTTPS because the first request to an HTTP link exposes its query before Apache can redirect it.

Run `apachectl configtest` before reloading Apache. Verify the homepage, a generated link containing repeated query parameters and a fragment, its `/preview` counterpart, a malformed link, and a request over HTTP. Inspect the access logs to confirm a dummy destination query is absent.

## Contributing

We welcome contributions from the community! If you have suggestions for improvements or new features, feel free to fork this repository and submit a pull request with your changes.

### Adding Changes

1. Fork the repository.
2. Create a new branch:
   ```bash
   git checkout -b feature-branch
   ```

3. Make your changes and commit them:
   ```bash
   git commit -am 'Add some feature'
   ```
4. Push to the branch:
   ```bash
   git push origin feature-branch
   ```
5. Create a new Pull Request.

### Adding Comments or Suggestions

If you have feedback or ideas for enhancements, please open an issue on GitHub or add comments directly in the code.

## License

You are welcome to use this site as you see fit. If you're using the live version of AnonymZ.io, feel free to utilize it without restrictions. However, self-hosting requires a different approach—if you deploy your own instance, please review and modify the code to suit your specific needs. You may remove the "View on GitHub" button and instead integrate the provided code within the body for a cleaner implementation. If you modify or rebuild the site, or use parts of it, you must also ensure the source code location remains visible.
```html
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
  .github-link {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 1000;
    text-decoration: none;
  }

  .github-button {
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0.7;
    transition: opacity 0.3s;
  }

  .github-button i {
    font-size: 50px;
    color: #ffffff;
  }

  .github-link:hover .github-button {
    opacity: 1;
  }

  .tooltip {
    position: absolute;
    bottom: 60px;
    right: 10px;
    background-color: rgba(0, 0, 0, 0.8);
    color: #fff;
    padding: 5px 10px;
    border-radius: 5px;
    font-size: 12px;
    white-space: nowrap;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.3s, visibility 0.3s;
  }

  .github-link:hover .tooltip {
    opacity: 1;
    visibility: visible;
  }
</style>

<a href="https://github.com/Afinity-Labs/AnonymZ" target="_blank" class="github-link">
  <div class="github-button">
    <i class="fa-brands fa-github"></i>
  </div>
  <span class="tooltip">View Source</span>
</a>
```

Thank you for supporting AnonymZ.io!

# donate

Thank you ❤️ for considering to donate to me. Here are several ways you may do so:

[![PayPal](https://srv-cdn.himpfen.io/badges/paypal/paypal-flat.svg)](https://paypal.me/FinchStudio)

**Bitcoin (BTC):** `bc1qfnpg8lvw65349utkezqx8j484ng0dlgv4x0cns` <br />
**Ethereum (ETH):** `0x3F3AAc69d3Eb2A397670651d04355650d39e5d0f` <br />
**Solana (SOL):** `9J3TdWRXF5EJALtDZcaikqF5vhEihT8AMxnjm3VGkzVL`
