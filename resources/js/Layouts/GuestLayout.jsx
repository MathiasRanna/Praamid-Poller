import ApplicationLogo from '@/Components/ApplicationLogo';
import LanguageSwitcher from '@/Components/LanguageSwitcher';
import CookieConsent from '@/Components/CookieConsent';
import { Link } from '@inertiajs/react';

export default function GuestLayout({ children }) {
    return (
        <div className="flex min-h-screen flex-col items-center bg-gray-100 pt-6 sm:justify-center sm:pt-0">
            <div className="flex items-center justify-between w-full max-w-md px-6">
                <Link href="/">
                    <ApplicationLogo className="h-20 w-20 rounded-md" />
                </Link>
                <LanguageSwitcher />
            </div>

            <div className="mt-6 w-full overflow-hidden bg-white px-6 py-4 shadow-md sm:max-w-md sm:rounded-lg">
                {children}
            </div>
            <CookieConsent />
        </div>
    );
}
