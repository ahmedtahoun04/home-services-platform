@extends('layouts.admin')

@section('title', 'Manage Services - homely')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-6">
    <div><h1 class="text-2xl font-bold text-slate-900 mb-1">Manage Services</h1><p class="text-sm text-slate-500">Add services, update their visibility, and maintain the customer catalog.</p></div>
    <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-tealPrimary hover:underline">← Dashboard</a>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-5">
    <section class="xl:col-span-1 bg-white border border-slate-200 rounded-xl p-5 shadow-sm h-fit">
        <h2 class="font-bold text-slate-900 mb-4">Add a service</h2>
        <form id="create-service-form" class="space-y-3">
            <label class="block text-xs font-semibold text-slate-600">Service name<input name="name" required maxlength="255" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></label>
            <label class="block text-xs font-semibold text-slate-600">Category<input name="category" required maxlength="100" placeholder="Plumbing, Electrical, Cleaning…" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></label>
            <label class="block text-xs font-semibold text-slate-600">Description<textarea name="description" maxlength="2000" rows="3" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea></label>
            <label class="block text-xs font-semibold text-slate-600">Price (USD)<input name="price" required type="number" min="0" step="0.01" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></label>
            <label class="block text-xs font-semibold text-slate-600">Service photo (JPG, PNG, WEBP · max 5MB)<input name="image" type="file" accept="image/jpeg,image/png,image/webp" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></label>
            <button class="w-full rounded-lg bg-tealPrimary px-4 py-2.5 text-sm font-bold text-white hover:bg-tealHover">Create service</button>
        </form>
    </section>

    <section class="xl:col-span-2 bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex flex-col sm:flex-row gap-3 sm:items-center">
            <h2 class="font-bold text-slate-900">Services catalog</h2>
            <input id="service-search" type="search" placeholder="Search services…" class="sm:ml-auto border border-slate-300 rounded-lg px-3 py-2 text-sm sm:w-64">
        </div>
        <div id="service-error" class="hidden m-4 rounded-lg bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm" role="alert"></div>
        <div id="service-list" class="divide-y divide-slate-100"><p class="p-8 text-center text-sm text-slate-500">Loading services…</p></div>
    </section>
</div>
<div id="edit-service-modal" class="hidden fixed inset-0 z-40 bg-slate-900/60 p-4 items-center justify-center" role="dialog" aria-modal="true" aria-labelledby="edit-service-title">
  <div class="w-full max-w-lg rounded-xl bg-white p-6 shadow-xl">
    <div class="flex items-center justify-between mb-4"><h2 id="edit-service-title" class="text-lg font-bold text-slate-900">Edit service</h2><button type="button" id="close-edit-service" class="text-slate-500" aria-label="Close">✕</button></div>
    <form id="edit-service-form" class="space-y-3">
      <input type="hidden" name="id">
      <label class="block text-xs font-semibold text-slate-600">Service name<input name="name" required maxlength="255" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></label>
      <label class="block text-xs font-semibold text-slate-600">Category<input name="category" required maxlength="100" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></label>
      <label class="block text-xs font-semibold text-slate-600">Description<textarea name="description" maxlength="2000" rows="3" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea></label>
      <label class="block text-xs font-semibold text-slate-600">Price (USD)<input name="price" required type="number" min="0" step="0.01" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></label>
      <label class="block text-xs font-semibold text-slate-600">Replace photo (optional)<input name="image" type="file" accept="image/jpeg,image/png,image/webp" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></label>
      <div class="flex justify-end gap-2 pt-2"><button type="button" id="cancel-edit-service" class="rounded-lg border border-slate-300 px-4 py-2 text-sm">Cancel</button><button class="rounded-lg bg-tealPrimary px-4 py-2 text-sm font-bold text-white">Save changes</button></div>
    </form>
  </div>
</div>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const endpoint = @json(route('admin.services.index'));
    const list = document.getElementById('service-list');
    const error = document.getElementById('service-error');
    const search = document.getElementById('service-search');
    const form = document.getElementById('create-service-form');
    const editModal = document.getElementById('edit-service-modal');
    const editForm = document.getElementById('edit-service-form');
    const esc = window.adminEsc;
    let timer;
    function showError(message) { error.textContent = message; error.classList.remove('hidden'); }
    async function loadServices() {
        error.classList.add('hidden');
        const url = new URL(endpoint, window.location.origin);
        if (search.value.trim()) url.searchParams.set('search', search.value.trim());
        const response = await window.adminApi(url.toString());
        if (!response.ok) { showError((response.data && response.data.message) || 'Could not load services.'); return; }
        const services = response.data.data || [];
        if (!services.length) { list.innerHTML = '<p class="p-8 text-center text-sm text-slate-500">No services found.</p>'; return; }
        list.innerHTML = services.map(function (service) {
            return '<article class="p-4 flex flex-col sm:flex-row sm:items-center gap-3 justify-between">' +
                '<div class="min-w-0 flex items-center gap-3">' + (service.image_url ? '<img src="' + esc(service.image_url) + '" alt="" class="w-16 h-16 rounded-lg object-cover border border-slate-200">' : '<div class="w-16 h-16 rounded-lg bg-slate-100 flex items-center justify-center text-xs text-slate-400">No photo</div>') + '<div><div class="font-bold text-slate-800">' + esc(service.name) + '</div><div class="text-xs text-slate-500 mt-1">' + esc(service.category) + ' · $' + Number(service.price).toFixed(2) + '</div><p class="text-xs text-slate-500 mt-1">' + esc(service.description || '') + '</p></div>' +
                '<div class="flex items-center gap-3 shrink-0"><span class="text-xs font-bold ' + (service.is_active ? 'text-emerald-700' : 'text-slate-500') + '">' + (service.is_active ? 'Active' : 'Inactive') + '</span>' +
                '<button type="button" data-id="' + service.id + '" class="edit-service rounded-lg border border-slate-300 px-3 py-2 text-xs font-bold hover:border-tealPrimary">Edit</button>' +
                '<button type="button" data-id="' + service.id + '" data-active="' + (service.is_active ? '1' : '0') + '" class="toggle-service rounded-lg border border-slate-300 px-3 py-2 text-xs font-bold hover:border-tealPrimary">' + (service.is_active ? 'Deactivate' : 'Activate') + '</button>' +
                '<button type="button" data-id="' + service.id + '" data-name="' + esc(service.name) + '" class="delete-service rounded-lg border border-rose-200 text-rose-700 px-3 py-2 text-xs font-bold hover:bg-rose-50">Delete</button></div></article>';
        }).join('');
    }
    form.addEventListener('submit', async function (event) {
        event.preventDefault();
        error.classList.add('hidden');
        const values = new FormData(form);
        const response = await window.adminApi(endpoint, { method: 'POST', body: values });
        if (!response.ok) {
            const errors = response.data && response.data.errors;
            showError(errors ? Object.values(errors).flat().join(' ') : ((response.data && response.data.message) || 'Could not create service.'));
            return;
        }
        form.reset();
        window.adminToast('Service created successfully.', 'success');
        loadServices();
    });
    list.addEventListener('click', async function (event) {
        const editButton = event.target.closest('.edit-service');
        if (editButton) {
            const response = await window.adminApi(endpoint + '/' + editButton.dataset.id);
            if (!response.ok) { showError((response.data && response.data.message) || 'Could not load service details.'); return; }
            const service = response.data.data || response.data;
            editForm.elements.id.value = service.id;
            editForm.elements.name.value = service.name || '';
            editForm.elements.category.value = service.category || '';
            editForm.elements.description.value = service.description || '';
            editForm.elements.price.value = service.price ?? '';
            editModal.classList.remove('hidden');
            editModal.classList.add('flex');
            return;
        }
        const deleteButton = event.target.closest('.delete-service');
        if (deleteButton) {
            const confirmed = window.confirm('Delete "' + deleteButton.dataset.name + '"? Services with existing bookings cannot be deleted; deactivate them instead.');
            if (!confirmed) return;
            deleteButton.disabled = true;
            const result = await window.adminApi(endpoint + '/' + deleteButton.dataset.id, { method: 'DELETE' });
            if (!result.ok) {
                showError((result.data && result.data.message) || (result.status === 409 ? 'This service has bookings. Deactivate it instead.' : 'Could not delete service.'));
                deleteButton.disabled = false;
                return;
            }
            window.adminToast('Service deleted successfully.', 'success');
            loadServices();
            return;
        }
        const button = event.target.closest('.toggle-service');
        if (!button) return;
        button.disabled = true;
        const active = button.dataset.active === '1';
        const response = await window.adminApi(endpoint + '/' + button.dataset.id, { method: 'PATCH', body: { is_active: !active } });
        if (!response.ok) { showError((response.data && response.data.message) || 'Could not update service.'); button.disabled = false; return; }
        window.adminToast('Service visibility updated.', 'success');
        loadServices();
    });
    function closeEditModal() { editModal.classList.add('hidden'); editModal.classList.remove('flex'); }
    document.getElementById('close-edit-service').addEventListener('click', closeEditModal);
    document.getElementById('cancel-edit-service').addEventListener('click', closeEditModal);
    editModal.addEventListener('click', function (event) { if (event.target === editModal) closeEditModal(); });
    document.addEventListener('keydown', function (event) { if (event.key === 'Escape') closeEditModal(); });
    editForm.addEventListener('submit', async function (event) {
        event.preventDefault();
        const id = editForm.elements.id.value;
        const values = new FormData(editForm);
        values.append('_method', 'PUT');
        const response = await window.adminApi(endpoint + '/' + id, { method: 'POST', body: values });
        if (!response.ok) {
            const errors = response.data && response.data.errors;
            showError(errors ? Object.values(errors).flat().join(' ') : ((response.data && response.data.message) || 'Could not save service.'));
            return;
        }
        closeEditModal();
        window.adminToast('Service updated successfully.', 'success');
        loadServices();
    });
    search.addEventListener('input', function () { clearTimeout(timer); timer = setTimeout(loadServices, 250); });
    loadServices();
});
</script>
@endpush
