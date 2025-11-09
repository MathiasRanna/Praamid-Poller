import { router } from '@inertiajs/react';
import { Button } from '@/Components/ui/button';
import { useState } from 'react';
import ConfirmationDialog from '@/Components/ConfirmationDialog';
import { useTranslations } from '@/lib/useTranslations';

export default function FerryRequestList({ ferryRequests }) {
    const [deleteDialog, setDeleteDialog] = useState({ isOpen: false, requestId: null });
    const { t, locale } = useTranslations();

    const handleDeleteClick = (id) => {
        setDeleteDialog({ isOpen: true, requestId: id });
    };

    const handleDeleteConfirm = () => {
        if (deleteDialog.requestId) {
            router.delete(route('ferry-requests.destroy', deleteDialog.requestId));
        }
        setDeleteDialog({ isOpen: false, requestId: null });
    };

    const handleDeleteCancel = () => {
        setDeleteDialog({ isOpen: false, requestId: null });
    };

    const formatDate = (dateString) => {
        return new Date(dateString).toLocaleDateString(locale === 'et' ? 'et-EE' : 'en-US', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric',
        });
    };

    const formatTime = (timeString) => {
        return new Date(`2000-01-01T${timeString}`).toLocaleTimeString(locale === 'et' ? 'et-EE' : 'en-US', {
            hour: '2-digit',
            minute: '2-digit',
            hour12: false,
        });
    };

    if (ferryRequests.length === 0) {
        return (
            <div className="bg-white shadow-sm sm:rounded-lg">
                <div className="p-6 text-center">
                    <div className="text-gray-500 mb-4">
                        <svg className="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <h3 className="text-lg font-medium text-gray-900 mb-2">{t('messages.no_ferry_requests_yet')}</h3>
                    <p className="text-gray-600">{t('messages.create_first_ferry_request')}</p>
                </div>
            </div>
        );
    }

    return (
        <div className="bg-white shadow-sm sm:rounded-lg">
            <div className="p-6">
                <h3 className="text-lg font-medium text-gray-900 mb-6">
                    {t('messages.your_ferry_polling_requests')} ({ferryRequests.length})
                </h3>
                
                <div className="space-y-4">
                    {ferryRequests.map((request) => (
                        <div key={request.id} className="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors">
                            <div className="flex items-start justify-between">
                                <div className="flex-1">
                                    <div className="flex items-center space-x-3 mb-2">
                                        <div className="flex-shrink-0">
                                            <div className="w-2 h-2 bg-blue-500 rounded-full"></div>
                                        </div>
                                        <h4 className="text-sm font-medium text-gray-900 flex items-center gap-2">
                                            {request.route}
                                            <span
                                                className={`inline-flex items-center px-2 py-0.5 rounded text-xs font-medium ${
                                                    request.vehicle_type === 'truck'
                                                        ? 'bg-purple-100 text-purple-800'
                                                        : 'bg-blue-100 text-blue-800'
                                                }`}
                                            >
                                                {request.vehicle_type === 'truck' ? t('messages.truck') : t('messages.car')}
                                            </span>
                                        </h4>
                                    </div>
                                    
                                    <div className="ml-5 space-y-1">
                                        <div className="flex items-center text-sm text-gray-600">
                                            <svg className="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            {formatDate(request.ferry_date)}
                                        </div>
                                        
                                        <div className="flex items-center text-sm text-gray-600">
                                            <svg className="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            {formatTime(request.time_from)} - {formatTime(request.time_to)}
                                        </div>
                                        
                                        <div className="flex items-center text-sm">
                                            <span className={`inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${
                                                request.notified 
                                                    ? 'bg-green-100 text-green-800' 
                                                    : 'bg-yellow-100 text-yellow-800'
                                            }`}>
                                                {request.notified ? t('messages.notified') : t('messages.monitoring')}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div className="flex-shrink-0 ml-4">
                                    <Button
                                        variant="outline"
                                        size="sm"
                                        onClick={() => handleDeleteClick(request.id)}
                                        className="text-red-600 hover:text-red-700 hover:bg-red-50 border-red-200"
                                    >
                                        <svg className="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        {t('messages.delete')}
                                    </Button>
                                </div>
                            </div>
                        </div>
                    ))}
                </div>
            </div>
            
            <ConfirmationDialog
                isOpen={deleteDialog.isOpen}
                onClose={handleDeleteCancel}
                onConfirm={handleDeleteConfirm}
                title={t('messages.delete_ferry_request')}
                message={t('messages.confirm_delete') + ' ' + t('messages.this_action_cannot_be_undone')}
                confirmText={t('messages.delete')}
                cancelText={t('messages.cancel')}
                variant="danger"
            />
        </div>
    );
}
