import { useEffect, useCallback } from 'react';

const SITE_KEY =
  (typeof window !== 'undefined' && window.VITE_RECAPTCHA_SITE_KEY) ||
  import.meta.env.VITE_RECAPTCHA_SITE_KEY ||
  '';

export function useRecaptcha() {
  useEffect(() => {
    if (!SITE_KEY) return;

    const scriptId = 'google-recaptcha-v3-script';
    if (document.getElementById(scriptId)) return;

    const script = document.createElement('script');
    script.id = scriptId;
    script.src = `https://www.google.com/recaptcha/api.js?render=${encodeURIComponent(SITE_KEY)}`;
    script.async = true;
    script.defer = true;
    document.head.appendChild(script);
  }, []);

  const executeRecaptcha = useCallback(async (action = 'submit_form') => {
    if (!SITE_KEY) return null;

    return new Promise((resolve) => {
      if (!window.grecaptcha) {
        resolve(null);
        return;
      }

      window.grecaptcha.ready(() => {
        window.grecaptcha
          .execute(SITE_KEY, { action })
          .then((token) => resolve(token))
          .catch(() => resolve(null));
      });
    });
  }, []);

  return { executeRecaptcha, isEnabled: Boolean(SITE_KEY) };
}

export default useRecaptcha;
