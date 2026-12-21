<section id="newsletter" class="relative z-10 -mb-16 px-4">
    <div class="container-cc">
        <div class="reveal relative overflow-hidden rounded-3xl bg-gradient-to-br from-brand-700 via-brand-600 to-teal p-8 text-white shadow-2xl sm:p-12">
            <div class="shape-grid absolute inset-0 opacity-30"></div>
            <div class="absolute -right-10 -top-10 h-48 w-48 rounded-full bg-accent/30 blur-3xl"></div>
            <div class="relative grid items-center gap-8 lg:grid-cols-2">
                <div class="flex items-start gap-4">
                    <span class="hidden h-14 w-14 shrink-0 place-items-center rounded-2xl bg-white/15 sm:grid"><x-icon name="send" class="h-7 w-7" /></span>
                    <div>
                        <h2 class="text-2xl font-extrabold !text-white sm:text-3xl">{{ $s('newsletter_title', 'Stay in the loop') }}</h2>
                        <p class="mt-2 text-brand-100">{{ $s('newsletter_text') }}</p>
                    </div>
                </div>
                @if(session('newsletter'))
                    <div class="flex items-center gap-3 rounded-2xl bg-white/15 p-5 font-semibold"><x-icon name="check" class="h-6 w-6 text-accent" /> {{ session('newsletter') }}</div>
                @else
                    <form method="post" action="/newsletter" class="flex flex-col gap-3 sm:flex-row">
                        @csrf
                        <input type="hidden" name="source" value="footer">
                        <input type="text" name="website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
                        <label class="sr-only" for="nl-email">Email address</label>
                        <input id="nl-email" name="email" type="email" required placeholder="Your email address" class="w-full rounded-xl border-0 bg-white px-5 py-3.5 text-navy outline-none placeholder:text-slate-400 focus:ring-4 focus:ring-accent/50">
                        <button class="btn btn-accent shrink-0 px-7 py-3.5 text-base">Subscribe</button>
                    </form>
                    @error('email')<p class="text-sm text-accent lg:col-span-2">{{ $message }}</p>@enderror
                @endif
            </div>
        </div>
    </div>
</section>
