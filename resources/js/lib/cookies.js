/**
 * Cookie utility functions for managing cookie consent
 */

const COOKIE_CONSENT_KEY = 'cookie_consent';
const COOKIE_EXPIRY_DAYS = 365;

/**
 * Set a cookie
 */
export function setCookie(name, value, days = COOKIE_EXPIRY_DAYS) {
    const date = new Date();
    date.setTime(date.getTime() + days * 24 * 60 * 60 * 1000);
    const expires = `expires=${date.toUTCString()}`;
    document.cookie = `${name}=${value};${expires};path=/;SameSite=Lax`;
}

/**
 * Get a cookie value
 */
export function getCookie(name) {
    const nameEQ = `${name}=`;
    const ca = document.cookie.split(';');
    for (let i = 0; i < ca.length; i++) {
        let c = ca[i];
        while (c.charAt(0) === ' ') c = c.substring(1, c.length);
        if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
    }
    return null;
}

/**
 * Delete a cookie
 */
export function deleteCookie(name) {
    document.cookie = `${name}=;expires=Thu, 01 Jan 1970 00:00:00 UTC;path=/;`;
}

/**
 * Check if user has given cookie consent
 */
export function hasCookieConsent() {
    return getCookie(COOKIE_CONSENT_KEY) === 'accepted';
}

/**
 * Set cookie consent
 */
export function setCookieConsent(accepted) {
    if (accepted) {
        setCookie(COOKIE_CONSENT_KEY, 'accepted');
    } else {
        setCookie(COOKIE_CONSENT_KEY, 'rejected');
    }
}

/**
 * Initialize Google Tag Manager if consent is given
 */
export function initializeGTM() {
    if (typeof window === 'undefined' || !window.GTM_ID) {
        return;
    }

    // Check if GTM is already initialized
    if (document.querySelector(`script[src*="googletagmanager.com/gtm.js?id=${window.GTM_ID}"]`)) {
        return;
    }

    if (hasCookieConsent()) {
        // Initialize dataLayer if not already initialized
        window.dataLayer = window.dataLayer || [];
        
        // Load GTM script
        const script = document.createElement('script');
        script.async = true;
        script.src = `https://www.googletagmanager.com/gtm.js?id=${window.GTM_ID}`;
        document.head.appendChild(script);

        // Add noscript iframe (for users with JavaScript disabled)
        const noscript = document.createElement('noscript');
        const iframe = document.createElement('iframe');
        iframe.src = `https://www.googletagmanager.com/ns.html?id=${window.GTM_ID}`;
        iframe.height = '0';
        iframe.width = '0';
        iframe.style.display = 'none';
        iframe.style.visibility = 'hidden';
        noscript.appendChild(iframe);
        document.body.insertBefore(noscript, document.body.firstChild);
    }
}

