@php
    $user = filament()->auth()->user();
@endphp

@if ($user)
    <span
        class="hidden"
        aria-hidden="true"
        x-data="{
            name: @js((string) filament()->getUserName($user)),
            email: @js((string) ($user->email ?? '')),
            attach() {
                const trigger = this.$el.parentElement?.querySelector('.fi-user-menu-trigger');
                if (! trigger || trigger.querySelector('.es-user-meta')) {
                    return;
                }

                const meta = document.createElement('span');
                meta.className = 'es-user-meta';

                const nameEl = document.createElement('span');
                nameEl.className = 'es-user-name';
                nameEl.textContent = this.name;
                meta.appendChild(nameEl);

                if (this.email) {
                    const emailEl = document.createElement('span');
                    emailEl.className = 'es-user-email';
                    emailEl.textContent = this.email;
                    meta.appendChild(emailEl);
                }

                const chevron = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                chevron.setAttribute('viewBox', '0 0 20 20');
                chevron.setAttribute('fill', 'currentColor');
                chevron.setAttribute('aria-hidden', 'true');
                chevron.setAttribute('class', 'es-user-chevron');
                const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                path.setAttribute('fill-rule', 'evenodd');
                path.setAttribute('clip-rule', 'evenodd');
                path.setAttribute('d', 'M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z');
                chevron.appendChild(path);

                trigger.appendChild(meta);
                trigger.appendChild(chevron);
            }
        }"
        x-init="$nextTick(() => attach())"
    ></span>
@endif
