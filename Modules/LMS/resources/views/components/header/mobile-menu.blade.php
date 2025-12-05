<div id="offcanvas-menu" class="bg-black/50 fixed size-full inset-0 invisible opacity-0 duration-300 z-[102]">
    <div class="offcanvas-menu-inner absolute top-0 bottom-0 right-0 rtl:right-auto rtl:left-0 flex flex-col py-4 bg-white w-64 sm:w-72 translate-x-full rtl:-translate-x-full duration-300 z-[103]">
        <!-- CLOSE MENU -->
        <button type="button" class="offcanvas-menu-close size-11 flex-center bg-white border border-transparent hover:border-primary absolute top-4 right-full rtl:right-auto rtl:left-full custom-transition">
            <i class="ri-close-line text-gray-500 dark:text-dark-text"></i>
        </button>
        <!-- header search -->
        <div class="px-4 pr-6 xl:pr-4">
            <x-theme::header.search />
        </div>

        <!-- Language Selector Mobile -->
        @if (count(get_languages()) > 0)
            <div class="px-4 mt-4 mb-2">
                <div class="flex items-center gap-2 bg-gray-100 px-3 py-2 rounded-md">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-600">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="2" y1="12" x2="22" y2="12"></line>
                        <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                    </svg>
                    <form method="get" action="{{ route('language.set') }}" id="language-form-mobile" class="flex-1">
                        @csrf
                        <input type="hidden" name="admin_id" value="{{ auth('admin')->check() ? auth('admin')->user()->id : null }}">
                        <input type="hidden" name="user_id" value="{{ auth()->check() ? auth()->user()->id : null }}">
                        <select name="locale" aria-label="Choisir la langue"
                            onchange="document.getElementById('language-form-mobile').submit();"
                            class="w-full text-gray-700 font-bold bg-transparent focus:outline-none cursor-pointer text-sm border-0">
                            @foreach (get_languages() as $language)
                                <option value="{{ $language->code }}" {{ app()->getLocale() == $language->code ? 'selected' : '' }}>
                                    {{ $language->name }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
            </div>
        @endif

        <div class="my-5 px-4 overflow-x-hidden grow">
            <ul class="leading-none text-heading dark:text-white font-medium">
                <li>
                    <a href="{{ route('home.index') }}" aria-label="Menu link" class="inline-block w-full py-3 hover:text-primary [&.active]:text-primary custom-transition active">
                        {{ translate('Home') }}
                    </a>
                </li>
                <li>
                    <a href="{{ route('course.list') }}" aria-label="Menu link" class="inline-block w-full py-3 hover:text-primary [&.active]:text-primary custom-transition">
                        {{ translate('Course') }}
                    </a>
                </li>
                <li>
                    <a href="{{ route('webinar.list') }}" aria-label="Menu link" class="inline-block w-full py-3 hover:text-primary [&.active]:text-primary custom-transition">
                        {{ translate('Webinaires') }}
                    </a>
                </li>
                <li>
                    <a href="{{ route('forumsList') }}" aria-label="Menu link" class="inline-block w-full py-3 hover:text-primary [&.active]:text-primary custom-transition">
                        {{ translate('Forums') }}
                    </a>
                </li>
                <li>
                    <a href="#" class="inline-block w-full py-3 hover:text-primary [&.active]:text-primary custom-transition">
                        {{ translate('Pages') }}
                    </a>
                    <ul class="flex flex-col">
                        <li>
                            <a href="{{ route('bundle.list') }}" aria-label="Menu link" class="sub-menu-link">
                                {{ translate('Course Bundle') }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('instructor.list') }}" aria-label="Menu link" class="sub-menu-link">
                                {{ translate('Instructor') }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('organization.list') }}" aria-label="Menu link" class="sub-menu-link">
                                {{ translate('Organization') }}
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="{{ route('blog.list') }}" aria-label="Menu link" class="inline-block w-full py-3 hover:text-primary [&.active]:text-primary custom-transition">
                        {{ translate('Blogs') }}
                    </a>
                </li>
                <li>
                    <a href="{{ route('contact.page') }}" aria-label="Menu link" class="inline-block w-full py-3 hover:text-primary [&.active]:text-primary custom-transition">
                        {{ translate('Contact') }}
                    </a>
                </li>
            </ul>
        </div>

    </div>
</div>
