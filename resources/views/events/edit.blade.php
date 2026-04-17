<x-layouts::app :title="'Edit Event'">

    <div class="max-w-3xl mx-auto px-4 py-6 space-y-6">

        <!-- HEADER -->
        <div class="flex items-start justify-between">

            <div>
                <h1 class="text-2xl font-bold tracking-tight flex items-center gap-2">
                    <!-- Pencil Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-700"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 113 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>

                    Edit Event
                </h1>

                <p class="text-sm text-gray-500 mt-1">
                    Update your event details and settings
                </p>
            </div>

            <a href="{{ route('events.index', $current_team) }}"
               class="text-sm text-gray-500 hover:text-black flex items-center gap-1">
                <!-- Back -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 19l-7-7 7-7"/>
                </svg>
                Back
            </a>
        </div>

        <!-- FORM CARD -->
        <div class="rounded-2xl border bg-white/80 dark:bg-neutral-900/60 backdrop-blur shadow-sm">

            <form method="POST"
                  action="{{ route('events.update', [$current_team, $event]) }}"
                  enctype="multipart/form-data"
                  class="p-6 space-y-6">

                @csrf
                @method('PUT')

                <!-- GRID -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <!-- TITLE -->
                    <div>
                        <label class="text-sm font-medium flex items-center gap-2">
                            <!-- Icon -->
                            <svg class="w-4 h-4 text-gray-500" fill="none"
                                 stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2"
                                      d="M4 6h16M4 12h16M4 18h7"/>
                            </svg>
                            Title
                        </label>

                        <input type="text" name="title"
                            value="{{ old('title', $event->title) }}"
                            class="mt-1 w-full rounded-xl border px-4 py-2 text-sm
                                   focus:ring-2 focus:ring-black/10
                                   dark:bg-neutral-900 dark:border-neutral-700">
                    </div>

                    <!-- LOCATION -->
                    <div>
                        <label class="text-sm font-medium flex items-center gap-2">
                            <!-- Pin -->
                            <svg class="w-4 h-4 text-gray-500" fill="none"
                                 stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2"
                                      d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                            </svg>
                            Location
                        </label>

                        <input type="text" name="location"
                            value="{{ old('location', $event->location) }}"
                            class="mt-1 w-full rounded-xl border px-4 py-2 text-sm
                                   focus:ring-2 focus:ring-black/10
                                   dark:bg-neutral-900 dark:border-neutral-700">
                    </div>

                </div>

                <!-- DESCRIPTION -->
                <div>
                    <label class="text-sm font-medium flex items-center gap-2">
                        <!-- Document -->
                        <svg class="w-4 h-4 text-gray-500" fill="none"
                             stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="2"
                                  d="M7 7h10M7 11h10M7 15h6"/>
                        </svg>
                        Description
                    </label>

                    <textarea name="description" rows="4"
                        class="mt-1 w-full rounded-xl border px-4 py-2 text-sm
                               focus:ring-2 focus:ring-black/10
                               dark:bg-neutral-900 dark:border-neutral-700">{{ old('description', $event->description) }}</textarea>
                </div>

                <!-- DATE / TIME -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <!-- DATE -->
                    <div>
                        <label class="text-sm font-medium flex items-center gap-2">
                            <!-- Calendar -->
                            <svg class="w-4 h-4 text-gray-500" fill="none"
                                 stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2"
                                      d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Date
                        </label>

                        <input type="date" name="date"
                            value="{{ old('date', optional($event->event_date)->format('Y-m-d')) }}"
                            class="mt-1 w-full rounded-xl border px-4 py-2 text-sm
                                   focus:ring-2 focus:ring-black/10
                                   dark:bg-neutral-900 dark:border-neutral-700">
                    </div>

                    <!-- TIME -->
                    <div>
                        <label class="text-sm font-medium flex items-center gap-2">
                            <!-- Clock -->
                            <svg class="w-4 h-4 text-gray-500" fill="none"
                                 stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2"
                                      d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Time
                        </label>

                        <input type="time" name="time"
                            value="{{ old('time', $event->event_time) }}"
                            class="mt-1 w-full rounded-xl border px-4 py-2 text-sm
                                   focus:ring-2 focus:ring-black/10
                                   dark:bg-neutral-900 dark:border-neutral-700">
                    </div>

                </div>

                <!-- STATUS + PRICE -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <!-- STATUS -->
                    <div>
                        <label class="text-sm font-medium flex items-center gap-2">
                            <!-- Status -->
                            <svg class="w-4 h-4 text-gray-500" fill="none"
                                 stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2"
                                      d="M9 12l2 2 4-4m7 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Status
                        </label>

                        <select name="status"
                            class="mt-1 w-full rounded-xl border px-3 py-2 text-sm
                                   focus:ring-2 focus:ring-black/10
                                   dark:bg-neutral-900 dark:border-neutral-700">

                            <option value="draft" @selected($event->status == 'draft')>Draft</option>
                            <option value="active" @selected($event->status == 'active')>Active</option>
                            <option value="completed" @selected($event->status == 'completed')>Completed</option>
                        </select>
                    </div>

                    <!-- PRICE -->
                    <div>
                        <label class="text-sm font-medium flex items-center gap-2">
                            <!-- Currency -->
                            <svg class="w-4 h-4 text-gray-500" fill="none"
                                 stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2"
                                      d="M12 8c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4z"/>
                            </svg>
                            Price
                        </label>

                        <input type="number" step="0.01" name="price"
                            value="{{ old('price', $event->price) }}"
                            class="mt-1 w-full rounded-xl border px-4 py-2 text-sm
                                   focus:ring-2 focus:ring-black/10
                                   dark:bg-neutral-900 dark:border-neutral-700">
                    </div>

                </div>

                <!-- BANNER -->
                <div class="space-y-2">

                    <label class="text-sm font-medium flex items-center gap-2">
                        <!-- Image -->
                        <svg class="w-4 h-4 text-gray-500" fill="none"
                             stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="2"
                                  d="M4 16l4-4a3 3 0 014 0l4 4m2-4h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Event Banner
                    </label>

                    @if($event->banner)
                        <img src="{{ asset('storage/' . $event->banner) }}"
                             class="w-full h-40 object-cover rounded-xl border mb-2">
                    @endif

                    <input type="file" name="banner"
                        class="w-full text-sm text-gray-500">
                </div>

                <!-- ACTIONS -->
                <div class="flex items-center justify-end gap-3 pt-4 border-t">

                    <a href="{{ route('events.index', $current_team) }}"
                       class="px-4 py-2 text-sm rounded-xl border hover:bg-gray-50">
                        Cancel
                    </a>

                    <button type="submit"
                        class="px-5 py-2 bg-black text-white rounded-xl text-sm font-medium hover:opacity-90 transition flex items-center gap-2">

                        <!-- Save -->
                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-width="2"
                                  d="M5 13l4 4L19 7"/>
                        </svg>

                        Update Event
                    </button>

                </div>

            </form>

        </div>

    </div>

</x-layouts::app>