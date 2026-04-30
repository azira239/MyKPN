@extends('layouts/layoutMaster')

@section('title', 'Rujukan Organisasi')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jstree/jstree.css') }}">
<style>
  .org-active > a { color: #198754 !important; font-weight: 600; }
  .org-inactive > a { color: #dc3545 !important; font-weight: 600; }
  #orgTree { padding: 1rem; min-height: 300px; }
</style>
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jstree/jstree.js') }}"></script>
@endsection

@section('content')
<h4 class="fw-semibold pt-3 mb-1">Rujukan Organisasi</h4>
<p class="mb-4">Paparan treeview dari data agensi/bahagian/seksyen/cawangan.</p>

<div class="card">
  <h5 class="card-header">Struktur Organisasi</h5>
  <div class="card-body">
    <div id="orgTree"></div>
  </div>
</div>
@endsection

@section('page-script')
<script>
document.addEventListener('DOMContentLoaded', function () {

  // ✅ confirm jquery
  if (typeof window.jQuery === 'undefined') {
    console.error('jQuery tak wujud. jsTree perlukan jQuery.');
    return;
  }

  const treeEl = $('#orgTree');
  const urlTree = @json(route('org.tree'));

  function statusClass(node){
    const st = parseInt(node?.data?.status ?? 1, 10);
    return st === 1 ? 'org-active' : 'org-inactive';
  }

  // ✅ destroy kalau init banyak kali
  if (treeEl.jstree(true)) treeEl.jstree('destroy');

  treeEl
    .jstree({
      core: {
        data: {
          url: urlTree,
          dataType: 'json'
        },
        themes: {
          responsive: true
        }
      },
      types: {
        root:        { icon: 'mdi mdi-sitemap' },
        kementerian: { icon: 'mdi mdi-domain' },
        bahagian:    { icon: 'mdi mdi-layers-triple' },
        seksyen:     { icon: 'mdi mdi-file-tree' },
        cawangan:    { icon: 'mdi mdi-source-branch' }
      },
      plugins: ['types', 'wholerow']
    })
    .on('loaded.jstree', function () {
      treeEl.jstree('open_all');
    })
    .on('ready.jstree after_open.jstree refresh.jstree', function () {
      const inst = treeEl.jstree(true);
      const all = inst.get_json('#', { flat: true });

      all.forEach(n => {
        const li = document.getElementById(n.id);
        if (!li) return;
        li.classList.remove('org-active', 'org-inactive');
        li.classList.add(statusClass(n));
      });
    });

});
</script>
@endsection
