<dialog class="panel w-full max-w-2xl max-h-[90vh]" id="application">
<div class="flex items-center justify-between mb-4">
  <div>
    <h3 class="text-lg font-extrabold">Apply to Become a Service Provider</h3>
    <p class="text-xs text-slate-500">Your application will be reviewed by Homely Admins.</p>
  </div>
  <button data-close class="p-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800"><i data-lucide="x" class="w-5 h-5"></i></button>
</div>
<form method="POST" action="{{ route('apply') }}" class="space-y-3.5 text-sm">
        @csrf
  <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
    <div>
      <label for="apply-category" class="block text-xs font-bold mb-1">Service Category *</label>
      <select id="apply-category" name="category" required class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800">@foreach($categories as $cat)<option>{{ $cat }}</option>@endforeach</select>
    </div>
    <div>
      <label for="apply-title" class="block text-xs font-bold mb-1">Service Title *</label>
      <input id="apply-title" name="name" type="text" required placeholder="e.g., Smart Home & Electrical Setup" class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800" />
    </div>
  </div>
  <div class="grid grid-cols-3 gap-3">
    <div>
      <label for="apply-price" class="block text-xs font-bold mb-1">Price (USD) *</label>
      <input id="apply-price" name="price" type="number" min="15" required value="85" class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800" />
    </div>
    <div>
      <label for="apply-exp" class="block text-xs font-bold mb-1">Experience (Yrs) *</label>
      <input id="apply-exp" name="experience" type="number" min="1" required value="4" class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800" />
    </div>
    <div>
      <label for="apply-response" class="block text-xs font-bold mb-1">Response Speed</label>
      <select id="apply-response" name="response_minutes" class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs">
        <option value="8">Under 10 mins</option>
        <option value="15">Under 20 mins</option>
        <option value="25">Under 30 mins</option>
      </select>
    </div>
  </div>
  <div>
    <label class="block text-xs font-bold mb-1.5">Languages Spoken *</label>
    <div class="flex flex-wrap gap-2 text-xs">
      <label class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border border-slate-200 dark:border-slate-700 cursor-pointer"><input type="checkbox" name="languages[]" value="EN" checked /> English</label>
      <label class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border border-slate-200 dark:border-slate-700 cursor-pointer"><input type="checkbox" name="languages[]" value="TR" checked /> Turkish</label>
      <label class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border border-slate-200 dark:border-slate-700 cursor-pointer"><input type="checkbox" name="languages[]" value="AR" /> Arabic</label>
      <label class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border border-slate-200 dark:border-slate-700 cursor-pointer"><input type="checkbox" name="languages[]" value="DE" /> German</label>
      <label class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border border-slate-200 dark:border-slate-700 cursor-pointer"><input type="checkbox" name="languages[]" value="RU" /> Russian</label>
      <label class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border border-slate-200 dark:border-slate-700 cursor-pointer"><input type="checkbox" name="languages[]" value="FR" /> French</label>
    </div>
  </div>
  <div>
    <label class="block text-xs font-bold mb-1">Istanbul Districts Covered *</label>
          <select class="field" multiple required name="areas[]" aria-label="Areas">
            <option selected>All Istanbul</option>
            @foreach(config('homely.districts') as $area)
                <option>{{ $area }}</option>
            @endforeach
          </select>
  </div>
  <div>
    <label for="apply-bio" class="block text-xs font-bold mb-1">Professional Bio &amp; Certifications *</label>
    <textarea id="apply-bio" name="description" rows="2" required placeholder="Describe your experience, tools, and certifications..." class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800"></textarea>
  </div>
  <div>
    <label for="apply-photo" class="block text-xs font-bold mb-1">Service Cover Photo URL (Optional)</label>
    <input id="apply-photo" name="photo" type="url" placeholder="https://images.unsplash.com/..." class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs" />
  </div>
  <div class="flex justify-end gap-2 pt-2">
    <button type="button" data-close class="px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-bold">Cancel</button>
    <button type="submit" class="px-5 py-2 rounded-xl bg-homely-teal hover:bg-homely-tealHover text-white text-xs font-bold">Submit Application</button>
  </div>
</form>
</dialog>
