@if(session('success'))
<div class="fixed inset-x-0 top-20 z-[60] mx-auto max-w-md px-4">
  <div class="rounded-xl border border-acid/30 bg-acid/15 px-4 py-3 text-sm text-acid">{{ session('success') }}</div>
</div>
@endif
@if(session('error'))
<div class="fixed inset-x-0 top-20 z-[60] mx-auto max-w-md px-4">
  <div class="rounded-xl border border-danger/30 bg-danger/15 px-4 py-3 text-sm text-danger">{{ session('error') }}</div>
</div>
@endif
