// JavaScript source documentation:
// public/sw.js contains client-side application behavior.
"use strict";

const CACHE_NAME = "offline-cache-v2";
const OFFLINE_URL = "/offline.html";

const filesToCache = [
    OFFLINE_URL
];

// Install the service worker and cache the offline page.
self.addEventListener("install", (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then((cache) => cache.addAll(filesToCache))
    );
});

// Try the network first when opening a page.
// Show the offline page if the network is unavailable.
self.addEventListener("fetch", (event) => {
    if (event.request.mode === "navigate") {
        event.respondWith(
            fetch(event.request).catch(() => {
                return caches.match(OFFLINE_URL);
            })
        );
    } else {
        event.respondWith(
            caches.match(event.request)
                .then((response) => {
                    return response || fetch(event.request);
                })
        );
    }
});

// Remove older versions of this service worker's cache only.
self.addEventListener("activate", (event) => {
    event.waitUntil(
        caches.keys().then((cacheNames) => {
            return Promise.all(
                cacheNames.map((cacheName) => {
                    if (
                        cacheName.startsWith("offline-cache-") &&
                        cacheName !== CACHE_NAME
                    ) {
                        return caches.delete(cacheName);
                    }
                })
            );
        })
    );
});
