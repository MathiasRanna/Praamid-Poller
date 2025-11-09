import { Head } from '@inertiajs/react';
import { usePage } from '@inertiajs/react';
import { useTranslations } from '@/lib/useTranslations';

export default function KeepTrackingConfirmation() {
    const { flash } = usePage().props;
    const { t } = useTranslations();

    return (
        <>
            <Head title={t('messages.keep_tracking_confirmation')} />
            <div className="min-h-screen flex items-center justify-center bg-gray-100">
                {flash?.success && (
                    <div className="bg-white border border-green-200 text-green-800 px-6 py-4 rounded-lg shadow-sm max-w-md mx-4">
                        <div className="flex items-center">
                            <svg className="w-6 h-6 text-green-500 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clipRule="evenodd" />
                            </svg>
                            <span className="font-medium text-base">{flash.success}</span>
                        </div>
                    </div>
                )}
            </div>
        </>
    );
}

