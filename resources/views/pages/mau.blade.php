@extends('layout.app')

@push('styles')
    @vite('resources/css/pages/index_show.css')
@endpush

@section('content')

    <div class="max-w-[1440px] mx-auto p-space-lg">
        

        <div class="flex flex-col w-full gap-space-lg">
                
                
            

        </div>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const items = document.querySelectorAll('.accordion-item');
                const expandAllBtn = document.getElementById('btn-expand-all');
                const collapseAllBtn = document.getElementById('btn-collapse-all');

                items.forEach(item => {
                    const toggle = item.querySelector('.accordion-toggle');
                    const content = item.querySelector('.accordion-content');
                    const chevron = item.querySelector('.chevron-icon');

                    toggle.addEventListener('click', () => {
                        const isExpanded = toggle.getAttribute('aria-expanded') === 'true';

                        if (isExpanded) {
                            content.classList.add('hidden');
                            toggle.setAttribute('aria-expanded', 'false');
                            chevron.classList.remove('rotate-180');
                        } else {
                            content.classList.remove('hidden');
                            toggle.setAttribute('aria-expanded', 'true');
                            chevron.classList.add('rotate-180');
                        }
                    });
                });

                expandAllBtn?.addEventListener('click', () => {
                    items.forEach(item => {
                        const toggle = item.querySelector('.accordion-toggle');
                        const content = item.querySelector('.accordion-content');
                        const chevron = item.querySelector('.chevron-icon');
                        content.classList.remove('hidden');
                        toggle.setAttribute('aria-expanded', 'true');
                        chevron.classList.add('rotate-180');
                    });
                });

                collapseAllBtn?.addEventListener('click', () => {
                    items.forEach(item => {
                        const toggle = item.querySelector('.accordion-toggle');
                        const content = item.querySelector('.accordion-content');
                        const chevron = item.querySelector('.chevron-icon');
                        content.classList.add('hidden');
                        toggle.setAttribute('aria-expanded', 'false');
                        chevron.classList.remove('rotate-180');
                    });
                });
            });
        </script>
    </div>



@endsection


