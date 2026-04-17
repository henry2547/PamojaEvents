<x-layouts::app :title="__('Create Event')">

<div class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-gray-100 dark:from-neutral-950 dark:via-neutral-900 dark:to-black">

    <div class="max-w-6xl mx-auto px-4 py-8 grid lg:grid-cols-3 gap-8">

        <!-- MAIN FORM -->
        <div class="lg:col-span-2">

            <!-- HEADER -->
            <div class="mb-6">
                <h1 class="text-3xl font-bold tracking-tight flex items-center gap-2">
                    <!-- Spark icon -->
                    <svg class="w-6 h-6 text-black dark:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2" d="M5 3l2.5 7L5 17l7-2.5L19 17l-2.5-7L19 3l-7 2.5L5 3z"/>
                    </svg>

                    Create Event
                </h1>

                <p class="text-sm text-gray-500 mt-1">
                    Build, preview and publish your event instantly
                </p>
            </div>

            <!-- FORM CARD -->
            <div class="rounded-2xl border bg-white/70 dark:bg-neutral-900/60 backdrop-blur shadow-sm p-6 hover:shadow-md transition">

                <form method="POST"
                      action="{{ route('events.store', $current_team) }}"
                      enctype="multipart/form-data"
                      class="space-y-5">

                    @csrf

                    <!-- TITLE -->
                    <div>
                        <label class="text-sm font-medium flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                            </svg>
                            Event Title
                        </label>

                        <input name="title"
                               x-model="form.title"
                               placeholder="e.g. Nairobi Tech Summit 2026"
                               class="mt-1 w-full border rounded-xl px-4 py-3 text-sm
                                      focus:ring-2 focus:ring-black/10 focus:border-black
                                      dark:bg-neutral-900 dark:border-neutral-700"
                               required>
                    </div>

                    <!-- DESCRIPTION -->
                    <div>
                        <label class="text-sm font-medium flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2" d="M7 7h10M7 11h10M7 15h6"/>
                            </svg>
                            Description
                        </label>

                        <textarea name="description"
                                  x-model="form.description"
                                  rows="4"
                                  placeholder="Describe your event..."
                                  class="mt-1 w-full border rounded-xl px-4 py-3 text-sm
                                         focus:ring-2 focus:ring-black/10
                                         dark:bg-neutral-900 dark:border-neutral-700"></textarea>
                    </div>

                    <!-- GRID -->
                    <div class="grid md:grid-cols-2 gap-4">

                        <!-- LOCATION -->
                        <div>
                            <label class="text-sm font-medium flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="2" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                                </svg>
                                Location
                            </label>

                            <input name="location"
                                   x-model="form.location"
                                   placeholder="City / Venue"
                                   class="mt-1 w-full border rounded-xl px-4 py-3 text-sm
                                          focus:ring-2 focus:ring-black/10"
                                   required>
                        </div>

                        <!-- STATUS -->
                        <div>
                            <label class="text-sm font-medium flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="2" d="M9 12l2 2 4-4"/>
                                </svg>
                                Status
                            </label>

                            <select name="status"
                                    x-model="form.status"
                                    class="mt-1 w-full border rounded-xl px-4 py-3 text-sm">
                                <option value="draft">Draft</option>
                                <option value="active">Active</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>

                        <!-- DATE -->
                        <div>
                            <label class="text-sm font-medium flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="2" d="M8 7V3m8 4V3m-9 8h10"/>
                                </svg>
                                Date
                            </label>

                            <input type="date"
                                   name="date"
                                   x-model="form.date"
                                   class="mt-1 w-full border rounded-xl px-4 py-3 text-sm">
                        </div>

                        <!-- TIME -->
                        <div>
                            <label class="text-sm font-medium flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="2" d="M12 8v4l3 3"/>
                                </svg>
                                Time
                            </label>

                            <input type="time"
                                   name="time"
                                   x-model="form.time"
                                   class="mt-1 w-full border rounded-xl px-4 py-3 text-sm">
                        </div>

                    </div>

                    <!-- PRICE -->
                    <div>
                        <label class="text-sm font-medium flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2" d="M12 8c-2 0-4 1.5-4 4s2 4 4 4 4-1.5 4-4-2-4-4-4z"/>
                            </svg>
                            Price (KES)
                        </label>

                        <input type="number"
                               name="price"
                               x-model="form.price"
                               placeholder="0"
                               class="mt-1 w-full border rounded-xl px-4 py-3 text-sm">
                    </div>

                    <!-- BANNER -->
                    <div>
                        <label class="text-sm font-medium flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2" d="M4 16l4-4a3 3 0 014 0l4 4"/>
                            </svg>
                            Event Banner
                        </label>

                        <input type="file"
                               name="banner"
                               class="mt-1 w-full border rounded-xl px-4 py-2 text-sm">
                    </div>

                    <!-- ACTIONS -->
                    <div class="flex items-center justify-between pt-4 border-t">

                        <a href="{{ route('events.index', $current_team) }}"
                           class="text-sm text-gray-500 hover:text-black transition">
                            Cancel
                        </a>

                        <button class="px-6 py-3 bg-black text-white rounded-xl hover:scale-[1.02] transition flex items-center gap-2">

                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>

                            Create Event
                        </button>
                    </div>

                </form>
            </div>

        </div>

        <!-- LIVE PREVIEW -->
        <div class="space-y-4 sticky top-6">

            <div class="rounded-2xl border bg-white/70 dark:bg-neutral-900/60 backdrop-blur p-6 shadow-sm">

                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-semibold flex items-center gap-2">
                        <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                        Live Preview
                    </h2>
                </div>

                <div class="space-y-4 text-sm">

                    <p class="text-xl font-bold" x-text="form.title || 'Event Title'"></p>

                    <p class="text-gray-500" x-text="form.description || 'Event description...'"></p>

                    <div class="text-gray-600">
                        📍 <span x-text="form.location || 'Location'"></span>
                    </div>

                    <div class="flex justify-between text-sm">
                        <span x-text="form.date || 'Date'"></span>
                        <span x-text="form.time || 'Time'"></span>
                    </div>

                    <div class="text-lg font-bold">
                        KES <span x-text="form.price || '0'"></span>
                    </div>

                    <span class="px-2 py-1 text-xs rounded-lg"
                          :class="{
                            'bg-yellow-100 text-yellow-700': form.status === 'draft',
                            'bg-green-100 text-green-700': form.status === 'active',
                            'bg-gray-200 text-gray-700': form.status === 'completed'
                          }"
                          x-text="form.status"></span>

                </div>

            </div>

        </div>

    </div>

</div>

<script>
function eventForm() {
    return {
        form: {
            title: '',
            description: '',
            location: '',
            status: 'draft',
            date: '',
            time: '',
            price: ''
        }
    }
}
</script>

</x-layouts::app>