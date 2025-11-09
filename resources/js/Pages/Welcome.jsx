import { Head, Link, usePage } from '@inertiajs/react';
import { Button } from '@/Components/ui/button';
import UserHome from '@/Pages/UserHome.jsx';
import LanguageSwitcher from '@/Components/LanguageSwitcher';
import CookieConsent from '@/Components/CookieConsent';
import { useTranslations } from '@/lib/useTranslations';

export default function Welcome({ auth, laravelVersion, phpVersion }) {
    const { ferryRequests = [], flash } = usePage().props;
    const { t } = useTranslations();

    if (auth?.user) {
        return <UserHome ferryRequests={ferryRequests} />;
    }

    return (
        <>
            <Head title={t('messages.welcome')} />
            <div className="min-h-screen flex items-center bg-gray-100">
                <div className="max-w-3xl mx-auto p-8 shadow-lg rounded-lg bg-white relative">
                    {flash?.success && (
                        <div className="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg shadow-sm">
                            <div className="flex items-center">
                                <svg className="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clipRule="evenodd" />
                                </svg>
                                <span className="font-medium">{flash.success}</span>
                            </div>
                        </div>
                    )}
                    {/* Language Switcher in top right */}
                    <div className="absolute top-4 right-4">
                        <LanguageSwitcher />
                    </div>
                    
                    <div className="flex justify-center mt-8">
                        <img
                            src="/assets/img/Praamid.jpg"
                            alt="Ferry"
                            className="w-[500px] object-cover rounded-md shadow-md"
                        />
                    </div>

                    {/* Details under the image */}
                    <div className="mt-8 text-center">
                        <h1 className="text-4xl md:text-5xl font-light tracking-wide text-gray-900">
                            {t('messages.ferry_poller')}
                        </h1>
                        <p className="mt-4 text-lg md:text-xl text-gray-700 leading-relaxed max-w-2xl mx-auto">
                            {t('messages.never_miss_ferry')}
                        </p>
                        {!auth?.user && (
                            <div className="mt-8 flex items-center justify-center gap-4">
                                <Link href={route('login')}>
                                    <Button className="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-md font-medium transition-colors">
                                        {t('messages.log_in')}
                                    </Button>
                                </Link>
                                <Link href={route('register')}>
                                    <Button variant="outline" className="border border-gray-300 text-gray-800 hover:bg-gray-50 px-6 py-3 rounded-md font-medium transition-colors">
                                        {t('messages.create_account')}
                                    </Button>
                                </Link>
                            </div>
                        )}
                    </div>

                </div>
            </div>
            <CookieConsent />
        </>
    );
}
