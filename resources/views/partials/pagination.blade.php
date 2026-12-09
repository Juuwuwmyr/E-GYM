@if ($paginator->hasPages())
<nav role="navigation" aria-label="Pagination" style="display:flex;align-items:center;justify-content:center;gap:.35rem;flex-wrap:wrap;padding:.75rem 0;">
  @php
    $base   = 'display:inline-flex;align-items:center;justify-content:center;min-width:34px;height:34px;padding:0 .65rem;border-radius:.5rem;font-size:.78rem;font-weight:600;text-decoration:none;';
    $link   = $base.'background:#fff;border:1px solid #E2E8F0;color:#374151;';
    $active = $base.'background:#0f2240;border:1px solid #0f2240;color:#fff;';
    $muted  = $base.'background:#F8FAFC;border:1px solid #F1F5F9;color:#CBD5E1;';
  @endphp

  @if ($paginator->onFirstPage())
    <span aria-disabled="true" style="{{ $muted }}">&lsaquo; Prev</span>
  @else
    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" style="{{ $link }}">&lsaquo; Prev</a>
  @endif

  @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
    @if ($page === $paginator->currentPage())
      <span aria-current="page" style="{{ $active }}">{{ $page }}</span>
    @else
      <a href="{{ $url }}" style="{{ $link }}">{{ $page }}</a>
    @endif
  @endforeach

  @if ($paginator->hasMorePages())
    <a href="{{ $paginator->nextPageUrl() }}" rel="next" style="{{ $link }}">Next &rsaquo;</a>
  @else
    <span aria-disabled="true" style="{{ $muted }}">Next &rsaquo;</span>
  @endif
</nav>
@endif
