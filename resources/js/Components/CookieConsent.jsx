import { useState, useEffect } from 'react';
import { useTranslations } from '@/lib/useTranslations';
import { hasCookieConsent, setCookieConsent, initializeGTM } from '@/lib/cookies';
import { Button } from '@/Components/ui/button';

export default function CookieConsent() {
    const { t } = useTranslations();
    
    const [showBanner, setShowBanner] = useState(false);

    useEffect(() => {
        // Only show banner if consent hasn't been given yet
        if (!hasCookieConsent()) {
            setShowBanner(true);
        }
    }, []);

    const handleAccept = () => {
        setCookieConsent(true);
        setShowBanner(false);
        initializeGTM();
    };

    const handleReject = () => {
        setCookieConsent(false);
        setShowBanner(false);
    };

    if (!showBanner) {
        return null;
    }

    return (
        <div className="fixed bottom-0 left-0 right-0 z-50 bg-white border-t border-gray-200 shadow-lg">
            <div className="max-w-7xl mx-auto px-4 py-4 sm:px-6 lg:px-8">
                <div className="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div className="flex-1">
                        <p className="text-sm text-gray-700">
                            {t('messages.cookie_consent_message')}
                        </p>
                        <p className="text-xs text-gray-500 mt-1">
                            {t('messages.cookie_consent_description')}
                        </p>
                    </div>
                    <div className="flex gap-3">
                        <Button
                            onClick={handleReject}
                            variant="outline"
                            size="sm"
                            className="whitespace-nowrap"
                        >
                            {t('messages.reject_cookies')}
                        </Button>
                        <Button
                            onClick={handleAccept}
                            size="sm"
                            className="bg-blue-600 hover:bg-blue-700 text-white whitespace-nowrap"
                        >
                            {t('messages.accept_cookies')}
                        </Button>
                    </div>
                </div>
            </div>
        </div>
    );
}

