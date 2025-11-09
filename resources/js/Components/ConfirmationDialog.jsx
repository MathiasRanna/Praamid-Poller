import { useState } from 'react';
import { Button } from '@/Components/ui/button';
import { useTranslations } from '@/lib/useTranslations';

export default function ConfirmationDialog({ 
    isOpen, 
    onClose, 
    onConfirm, 
    title, 
    message, 
    confirmText,
    cancelText,
    variant = "danger" // "danger" or "warning"
}) {
    const { t } = useTranslations();
    
    // Use provided text or fallback to translations
    const dialogTitle = title || t('messages.confirm_action');
    const dialogMessage = message || t('messages.are_you_sure');
    const dialogConfirmText = confirmText || t('messages.confirm');
    const dialogCancelText = cancelText || t('messages.cancel');
    
    if (!isOpen) return null;

    const handleBackdropClick = (e) => {
        if (e.target === e.currentTarget) {
            onClose();
        }
    };

    const getButtonStyles = () => {
        if (variant === "danger") {
            return "bg-red-600 hover:bg-red-700 text-white";
        }
        return "bg-yellow-600 hover:bg-yellow-700 text-white";
    };

    return (
        <div 
            className="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
            onClick={handleBackdropClick}
        >
            <div className="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
                <div className="p-6">
                    <div className="flex items-center mb-4">
                        {variant === "danger" ? (
                            <div className="flex-shrink-0 w-10 h-10 mx-auto bg-red-100 rounded-full flex items-center justify-center">
                                <svg className="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.268 19.5c-.77.833.192 2.5 1.732 2.5z" />
                                </svg>
                            </div>
                        ) : (
                            <div className="flex-shrink-0 w-10 h-10 mx-auto bg-yellow-100 rounded-full flex items-center justify-center">
                                <svg className="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.268 19.5c-.77.833.192 2.5 1.732 2.5z" />
                                </svg>
                            </div>
                        )}
                    </div>
                    
                    <h3 className="text-lg font-medium text-gray-900 text-center mb-2">
                        {dialogTitle}
                    </h3>
                    
                    <p className="text-sm text-gray-600 text-center mb-6">
                        {dialogMessage}
                    </p>
                    
                    <div className="flex space-x-3">
                        <Button
                            variant="outline"
                            onClick={onClose}
                            className="flex-1 border-gray-300 text-gray-700 hover:bg-gray-50"
                        >
                            {dialogCancelText}
                        </Button>
                        <Button
                            onClick={onConfirm}
                            className={`flex-1 ${getButtonStyles()}`}
                        >
                            {dialogConfirmText}
                        </Button>
                    </div>
                </div>
            </div>
        </div>
    );
}
