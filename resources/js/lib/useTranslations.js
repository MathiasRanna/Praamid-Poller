import { usePage } from '@inertiajs/react';

export function useTranslations() {
    const { translations, locale } = usePage().props;
    
    const t = (key, fallback = null) => {
        const keys = key.split('.');
        let value = translations;
        
        for (const k of keys) {
            if (value && typeof value === 'object' && k in value) {
                value = value[k];
            } else {
                return fallback || key;
            }
        }
        
        return value || fallback || key;
    };
    
    return {
        t,
        locale,
        translations
    };
}
