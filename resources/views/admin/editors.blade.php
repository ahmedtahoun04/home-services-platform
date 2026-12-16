<dialog id="service-editor" class="panel w-full max-w-2xl max-h-[90vh]">
<div class="flex items-center justify-between mb-4">
  <h3 id="service-modal-title" class="text-lg font-extrabold">Add New Service</h3>
  <button data-close class="p-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800"><i data-lucide="x" class="w-5 h-5"></i></button>
</div>
<form id="edit-form" method="POST" action="{{ route('admin.services.store') }}" class="space-y-3.5 text-sm">
    <p role="alert" class="text-rose-600"></p>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
  <div>
    <label class="block text-xs font-bold mb-1">Service Title *</label>
    <input id="edit-service-name" name="name" type="text" required class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800" />
  </div>
  <div>
    <label class="block text-xs font-bold mb-1">Category *</label>
    <select id="edit-service-category" name="category" required class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800">@foreach($categories as $cat)<option>{{ $cat }}</option>@endforeach</select>
  </div>
</div>
<div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
  <div>
    <label class="block text-xs font-bold mb-1">Provider Name</label>
    <input id="edit-service-provider" name="provider" type="text" class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800" />
  </div>
  <div>
    <label class="block text-xs font-bold mb-1">Price (USD) *</label>
    <input id="edit-service-price" name="price" type="number" min="0" step="0.01" required class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800" />
  </div>
  <div>
    <label class="block text-xs font-bold mb-1">Experience (Yrs)</label>
    <input id="edit-service-exp" name="experience" type="number" min="0" value="5" class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800" />
  </div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
  <div>
    <label class="block text-xs font-bold mb-1">Languages (comma sep.)</label>
    <input id="edit-service-langs" name="languages" type="text" value="EN, TR" class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800" />
  </div>
  <div>
    <label class="block text-xs font-bold mb-1">Avg. Response (mins)</label>
    <input id="edit-service-resp" name="response_minutes" type="number" min="1" value="8" class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800" />
  </div>
</div>
<div>
  <label class="block text-xs font-bold mb-1">Areas Covered (comma sep. or "All Istanbul")</label>
  <input id="edit-service-areas" name="areas" type="text" value="All Istanbul" class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800" />
</div>
<div>
  <label class="block text-xs font-bold mb-1">Cover photo</label>
  <label class="block mb-2">Upload a cover photo (up to 2 MB)
      <input type="file" class="field" name="image" accept="image/png,image/jpeg,image/webp">
  </label>
  <input id="edit-service-photo" name="photo" type="url" placeholder="https://images.unsplash.com/..." class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800" />
</div>
<div>
  <label class="block text-xs font-bold mb-1">Description</label>
  <textarea id="edit-service-desc" name="description" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800"></textarea>
</div>
    <label class="block">Rating (0–5)
        <input class="field" name="rating" type="number" step="0.1" min="0" max="5" value="0" required>
    </label>
  <div class="flex justify-end gap-2 pt-2">
    <button type="button" data-close class="px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-bold">Cancel</button>
    <button type="submit" class="px-5 py-2 rounded-xl bg-homely-teal hover:bg-homely-tealHover text-white text-xs font-bold">Save Service</button>
  </div>
</form>
</dialog>
<dialog id="category-editor" class="panel w-full max-w-lg">
<div class="flex items-center justify-between mb-4">
  <h3 class="text-lg font-extrabold">Add New Service Category</h3>
  <button data-close class="p-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800"><i data-lucide="x" class="w-5 h-5"></i></button>
</div>
<form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-3.5 text-sm">
    @csrf
  <div>
    <label class="block text-xs font-bold mb-1">Category Name *</label>
    <input id="new-cat-name" name="name" type="text" required placeholder="e.g., Appliance Repair" class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800" />
  </div>
  <div>
    <label class="block text-xs font-bold mb-1">Lucide Icon Name</label>
    <input id="new-cat-icon" name="icon" type="text" value="wrench" placeholder="wrench, zap, sparkles, trees, paintbrush..." class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800" />
  </div>
  <div>
    <label class="block text-xs font-bold mb-1">Cover Photo URL</label>
    <input id="new-cat-photo" name="photo" type="url" placeholder="https://images.unsplash.com/..." class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800" />
  </div>
  <div class="flex justify-end gap-2 pt-2">
    <button type="button" data-close class="px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-bold">Cancel</button>
    <button type="submit" class="px-5 py-2 rounded-xl bg-homely-teal text-white text-xs font-bold">Create Category</button>
  </div>
</form>
</dialog>
