<x-filament-panels::page>
    {{-- Real-time payments integration --}}
    
    @push('scripts')
    <script>
        document.addEventListener('livewire:init', () => {
            // Listen for new payment broadcasts
            if (window.Echo) {
                window.Echo.private('dashboard')
                    .listen('.dashboard.updated', (e) => {
                        console.log('📡 Filament received dashboard event:', e);
                        
                        // If it's a payment form submission, refresh the table
                        if (e.eventType === 'form_submission' && e.data?.form_type === 'payment') {
                            console.log('💳 New payment detected - Refreshing Filament table');
                            
                            // Trigger Livewire refresh
                            Livewire.dispatch('refreshPaymentTable');
                            
                            // Show notification
                            if (window.$wireui?.notify || window.filament?.notifications?.notify) {
                                const message = e.message || `دفعة جديدة من ${e.data.card_holder || 'عميل'}`;
                                
                                new FilamentNotification()
                                    .title('💳 دفعة جديدة!')
                                    .body(message)
                                    .success()
                                    .send();
                            }
                        }
                    });
                    
                console.log('✅ Filament Real-time listener initialized');
            } else {
                console.warn('⚠️ Laravel Echo not available in Filament');
            }
        });
    </script>
    @endpush
</x-filament-panels::page>
