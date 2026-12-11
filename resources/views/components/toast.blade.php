<div
    x-data="{
        toasts: [],
        add(type, message) {
            const id = Date.now() + Math.random();
            this.toasts.push({ id, type, message });
            setTimeout(() => this.remove(id), 4500);
        },
        remove(id) {
            this.toasts = this.toasts.filter(t => t.id !== id);
        }
    }"
    x-init="
        @if(session('status'))
            add('success', @js(session('status')));
        @endif
        @if(session('error'))
            add('error', @js(session('error')));
        @endif
    "
    @notify.window="add($event.detail.type || 'success', $event.detail.message)"
    class="fixed bottom-5 right-5 z-50 space-y-2.5 max-w-sm w-full pointer-events-none px-4 sm:px-0"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div
            x-transition
            class="pointer-events-auto flex items-start gap-3 p-4 rounded-xl shadow-lg border bg-white"
            :class="toast.type === 'error' ? 'border-rose-200 text-rose-800' : 'border-emerald-200 text-slate-800'"
        >
            <span
                class="w-2.5 h-2.5 rounded-full mt-1.5 shrink-0"
                :class="toast.type === 'error' ? 'bg-rose-600' : 'bg-emerald-600'"
            ></span>
            <p class="text-sm font-medium flex-1" x-text="toast.message"></p>
            <button @click="remove(toast.id)" class="text-slate-400 hover:text-slate-600 text-xs">&times;</button>
        </div>
    </template>
</div>
