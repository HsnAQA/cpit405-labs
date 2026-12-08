// CPIT-405 Lab 7: consume the Unsplash search API three ways
// 1) XMLHttpRequest  2) fetch with promises  3) fetch with async/await

const API_URL = "https://api.unsplash.com/search/photos";

const form = document.getElementById("search-form");
const input = document.getElementById("search-input");
const statusText = document.getElementById("status");
const results = document.getElementById("results");
const keyBox = document.getElementById("key-box");
const keyInput = document.getElementById("key-input");
const keySave = document.getElementById("key-save");

// The key comes from config.js, or from a key the visitor saved in this browser.
function getAccessKey() {
  if (UNSPLASH_ACCESS_KEY) {
    return UNSPLASH_ACCESS_KEY;
  }
  return localStorage.getItem("unsplashKey") || "";
}

function buildUrl(query) {
  return API_URL + "?query=" + encodeURIComponent(query) + "&per_page=12";
}

// 1) XMLHttpRequest
function searchWithXHR(query) {
  const xhr = new XMLHttpRequest();
  xhr.open("GET", buildUrl(query));
  xhr.setRequestHeader("Authorization", "Client-ID " + getAccessKey());
  xhr.onreadystatechange = function () {
    // readyState 4 means the request is done
    if (xhr.readyState === 4) {
      if (xhr.status === 200) {
        const data = JSON.parse(xhr.responseText);
        showPhotos(data.results, "XMLHttpRequest");
      } else {
        showError(xhr.status);
      }
    }
  };
  xhr.send();
}

// 2) fetch with promises
function searchWithPromises(query) {
  fetch(buildUrl(query), {
    headers: { Authorization: "Client-ID " + getAccessKey() }
  })
    .then(function (response) {
      if (!response.ok) {
        throw new Error(response.status);
      }
      return response.json();
    })
    .then(function (data) {
      showPhotos(data.results, "fetch with promises");
    })
    .catch(function (error) {
      showError(error.message);
    });
}

// 3) fetch with async and await
async function searchWithAsync(query) {
  try {
    const response = await fetch(buildUrl(query), {
      headers: { Authorization: "Client-ID " + getAccessKey() }
    });
    if (!response.ok) {
      throw new Error(response.status);
    }
    const data = await response.json();
    showPhotos(data.results, "fetch with async/await");
  } catch (error) {
    showError(error.message);
  }
}

// Build the result cards with the DOM API
function showPhotos(photos, methodName) {
  results.innerHTML = "";

  if (photos.length === 0) {
    statusText.textContent = "No photos found.";
    return;
  }

  statusText.textContent = photos.length + " photos loaded using " + methodName + ".";

  photos.forEach(function (photo) {
    const card = document.createElement("figure");
    card.className = "card";

    const link = document.createElement("a");
    link.href = photo.links.html;
    link.target = "_blank";
    link.rel = "noopener";

    const img = document.createElement("img");
    img.src = photo.urls.small;
    img.alt = photo.alt_description || "Unsplash photo";
    img.loading = "lazy";
    link.appendChild(img);

    const caption = document.createElement("figcaption");
    caption.textContent = "Photo by " + photo.user.name;

    card.appendChild(link);
    card.appendChild(caption);
    results.appendChild(card);
  });
}

function showError(code) {
  results.innerHTML = "";
  if (String(code) === "401") {
    statusText.textContent = "The Access Key is not valid (401).";
    keyBox.hidden = false;
  } else {
    statusText.textContent = "The request failed (" + code + "). Try again.";
  }
}

// Submit event: works with the button and with the Enter key
form.addEventListener("submit", function (event) {
  event.preventDefault();
  const query = input.value.trim();
  if (query === "") {
    return;
  }
  if (getAccessKey() === "") {
    keyBox.hidden = false;
    statusText.textContent = "Add an Unsplash Access Key first.";
    return;
  }

  statusText.textContent = "Loading...";
  const method = document.querySelector("input[name='method']:checked").value;
  if (method === "xhr") {
    searchWithXHR(query);
  } else if (method === "promises") {
    searchWithPromises(query);
  } else {
    searchWithAsync(query);
  }
});

// Keyboard event: Escape clears the search box and the results
input.addEventListener("keydown", function (event) {
  if (event.key === "Escape") {
    input.value = "";
    results.innerHTML = "";
    statusText.textContent = "";
  }
});

keySave.addEventListener("click", function () {
  const key = keyInput.value.trim();
  if (key !== "") {
    localStorage.setItem("unsplashKey", key);
    keyBox.hidden = true;
    statusText.textContent = "Key saved in this browser. Search again.";
  }
});

if (getAccessKey() === "") {
  keyBox.hidden = false;
}
