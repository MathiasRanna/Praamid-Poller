import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.jsx';
import { Head, usePage } from '@inertiajs/react';
import FerryRequestForm from '@/Components/FerryRequestForm';
import FerryRequestList from '@/Components/FerryRequestList';
import { useTranslations } from '@/lib/useTranslations';

export default function UserHome({ ferryRequests }) {
    const { flash } = usePage().props;
    const { t } = useTranslations();

    return (
        <AuthenticatedLayout
            header={
                <div className="flex items-center justify-between">
                    <div>
                        <h2 className="text-2xl font-bold text-gray-900">
                            {t('messages.ferry_poller')}
                        </h2>
                        <p className="mt-1 text-sm text-gray-600">
                            {t('messages.monitor_ferry_availability')}
                        </p>
                    </div>
                    <div className="hidden sm:flex items-center space-x-2">
                        <div className="w-3 h-3 bg-green-400 rounded-full animate-pulse"></div>
                        <span className="text-sm text-gray-600">{t('messages.system_active')}</span>
                    </div>
                </div>
            }
        >
            <Head title={t('messages.home')} />

            <div className="py-12">
                <div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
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

                    <div className="space-y-6">
                        <FerryRequestForm />
                        <FerryRequestList ferryRequests={ferryRequests} />


                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
