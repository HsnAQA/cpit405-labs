# Lab 7: Asynchronous JavaScript (Ajax)

A page that searches photos with the Unsplash API (`GET https://api.unsplash.com/search/photos`).
The same search can run three ways, picked with the radio buttons:

1. `XMLHttpRequest` (`searchWithXHR` in `script.js`)
2. `fetch` with promises (`searchWithPromises`)
3. `fetch` with `async` and `await` (`searchWithAsync`)

The result cards are created with the DOM API (`createElement`, `appendChild`).
Events: `submit` on the form (button or Enter key) and `keydown` on the search box (Escape clears it).

## Setup

1. Create an app on https://unsplash.com/developers and copy its **Access Key**.
2. Put it in `config.js`: `const UNSPLASH_ACCESS_KEY = "your key";`
3. Open `index.html`, or the GitHub Pages link.

Keep the key out of Git: the Unsplash API terms say the Access Key must stay confidential.
After adding it, run `git update-index --skip-worktree Lab7/config.js` so Git ignores your local copy.

If `config.js` has no key, the page asks for one and keeps it in the browser (`localStorage`).

## Testing with Postman

- Method: `GET`
- URL: `https://api.unsplash.com/search/photos?query=jeddah`
- Header: `Authorization: Client-ID YOUR_ACCESS_KEY`
