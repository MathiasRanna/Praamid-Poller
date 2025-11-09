import { Link } from '@inertiajs/react';
import { useTranslations } from '@/lib/useTranslations';
import { useState, useEffect, useRef } from 'react';

export default function LanguageSwitcher() {
    const { t, locale } = useTranslations();
    const [isOpen, setIsOpen] = useState(false);
    const dropdownRef = useRef(null);
    const timeoutRef = useRef(null);

    const currentLanguage = locale === 'en' ? 'EN' : 'ET';
    const otherLanguage = locale === 'en' ? 'ET' : 'EN';
    const otherLocale = locale === 'en' ? 'et' : 'en';

    const handleMouseEnter = () => {
        if (timeoutRef.current) {
            clearTimeout(timeoutRef.current);
        }
        setIsOpen(true);
    };

    const handleMouseLeave = () => {
        timeoutRef.current = setTimeout(() => {
            setIsOpen(false);
        }, 150); // Small delay to allow moving to dropdown
    };

    // Close dropdown when clicking outside
    useEffect(() => {
        function handleClickOutside(event) {
            if (dropdownRef.current && !dropdownRef.current.contains(event.target)) {
                setIsOpen(false);
            }
        }

        document.addEventListener('mousedown', handleClickOutside);
        return () => {
            document.removeEventListener('mousedown', handleClickOutside);
            if (timeoutRef.current) {
                clearTimeout(timeoutRef.current);
            }
        };
    }, []);

    return (
        <div 
            ref={dropdownRef}
            className="relative inline-block"
            onMouseEnter={handleMouseEnter}
            onMouseLeave={handleMouseLeave}
        >
            {/* Current language button */}
            <div 
                className="flex items-center space-x-1 cursor-pointer px-2 py-1 rounded-md hover:bg-gray-100 transition-colors"
                onClick={() => setIsOpen(!isOpen)}
            >
                <svg className="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129" />
                </svg>
                <span className="text-sm font-medium text-gray-700">{currentLanguage}</span>
                <svg className={`w-3 h-3 text-gray-500 transition-transform ${isOpen ? 'rotate-180' : ''}`} fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 9l-7 7-7-7" />
                </svg>
            </div>

            {/* Invisible bridge to help with mouse movement */}
            {isOpen && (
                <div className="absolute right-0 top-full w-full h-1 bg-transparent z-40"></div>
            )}

            {/* Dropdown menu */}
            {isOpen && (
                <div className="absolute right-0 top-full w-20 bg-white rounded-md shadow-lg border border-gray-200 py-1 z-50">
                    <Link
                        href={route('language.switch', { locale: otherLocale })}
                        className="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors"
                        onClick={() => setIsOpen(false)}
                    >
                        {otherLanguage}
                    </Link>
                </div>
            )}
        </div>
    );
}