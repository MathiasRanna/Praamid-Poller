import { useState } from 'react';
import { useForm } from '@inertiajs/react';
import { Button } from '@/Components/ui/button';
import { useTranslations } from '@/lib/useTranslations';

export default function FerryRequestForm() {
    const { t, locale } = useTranslations();
    const { data, setData, post, processing, errors, reset } = useForm({
        ferry_date: '',
        route: '',
        time_from: '',
        time_to: '',
        vehicle_type: 'car',
        locale: locale,
    });

    const routes = [
        'Heltermaa (Hiiumaa) → Rohuküla (Mandri-Eesti)',
        'Rohuküla (Mandri-Eesti) → Heltermaa (Hiiumaa)',
        'Kuivastu (Muhu ja Saaremaa) → Virtsu (Mandri-Eesti)',
        'Virtsu (Mandri-Eesti) → Kuivastu (Muhu ja Saaremaa)',
    ];

    const handleSubmit = (e) => {
        e.preventDefault();
        post(route('ferry-requests.store'), {
            onSuccess: () => {
                reset();
            },
        });
    };

    return (
        <div className="bg-white shadow-sm sm:rounded-lg">
            <div className="p-6">
                <h3 className="text-lg font-medium text-gray-900 mb-6">
                    {t('messages.schedule_ferry_polling')}
                </h3>
                
                <form onSubmit={handleSubmit} className="space-y-6">
                    {/* Vehicle Type Field */}
                    <div>
                        <label htmlFor="vehicle_type" className="block text-sm font-medium text-gray-700 mb-2">
                            {t('messages.vehicle_type')}
                        </label>
                        <select
                            id="vehicle_type"
                            value={data.vehicle_type}
                            onChange={(e) => setData('vehicle_type', e.target.value)}
                            className="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            required
                        >
                            <option value="car">{t('messages.car')}</option>
                            <option value="truck">{t('messages.truck')}</option>
                        </select>
                        {errors.vehicle_type && (
                            <p className="mt-1 text-sm text-red-600">{errors.vehicle_type}</p>
                        )}
                    </div>
                    {/* Date Field */}
                    <div>
                        <label htmlFor="ferry_date" className="block text-sm font-medium text-gray-700 mb-2">
                            {t('messages.date')}
                        </label>
                        <input
                            type="date"
                            id="ferry_date"
                            value={data.ferry_date}
                            onChange={(e) => setData('ferry_date', e.target.value)}
                            className="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            min={new Date().toISOString().split('T')[0]}
                            required
                        />
                        {errors.ferry_date && (
                            <p className="mt-1 text-sm text-red-600">{errors.ferry_date}</p>
                        )}
                    </div>

                    {/* Route Field */}
                    <div>
                        <label htmlFor="route" className="block text-sm font-medium text-gray-700 mb-2">
                            {t('messages.route')}
                        </label>
                        <select
                            id="route"
                            value={data.route}
                            onChange={(e) => setData('route', e.target.value)}
                            className="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            required
                        >
                            <option value="">{t('messages.select_a_route')}</option>
                            {routes.map((route) => (
                                <option key={route} value={route}>
                                    {route}
                                </option>
                            ))}
                        </select>
                        {errors.route && (
                            <p className="mt-1 text-sm text-red-600">{errors.route}</p>
                        )}
                    </div>

                    {/* Time Range Fields */}
                    <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label htmlFor="time_from" className="block text-sm font-medium text-gray-700 mb-2">
                                {t('messages.time_from')}
                            </label>
                            <input
                                type="time"
                                id="time_from"
                                value={data.time_from}
                                onChange={(e) => setData('time_from', e.target.value)}
                                className="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                required
                            />
                            {errors.time_from && (
                                <p className="mt-1 text-sm text-red-600">{errors.time_from}</p>
                            )}
                        </div>

                        <div>
                            <label htmlFor="time_to" className="block text-sm font-medium text-gray-700 mb-2">
                                {t('messages.time_to')}
                            </label>
                            <input
                                type="time"
                                id="time_to"
                                value={data.time_to}
                                onChange={(e) => setData('time_to', e.target.value)}
                                className="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                required
                            />
                            {errors.time_to && (
                                <p className="mt-1 text-sm text-red-600">{errors.time_to}</p>
                            )}
                        </div>
                    </div>

                    {/* Submit Button */}
                    <div className="flex justify-end">
                        <Button
                            type="submit"
                            disabled={processing}
                            className="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-md font-medium transition-colors"
                        >
                            {processing ? t('messages.scheduling') : t('messages.schedule_polling')}
                        </Button>
                    </div>
                </form>
            </div>
        </div>
    );
}
