
@extends('admin-module.app')
@section('content')
<h2>Admin Analytics Dashboard</h2>
<div>Total Watch Time: {{ floor($totalWatchTime/3600) }}h {{ floor(($totalWatchTime%3600)/60) }}m</div>
<div>Active Users: {{ $activeUsers }}</div>

<div class="row my-4">
  <div class="col-md-6">
    <h4>Most Viewed Videos</h4>
    <ul>@foreach($mostViewed as $v)
      <li>{{ $v->title }} — {{ $v->views_count }} views</li>
    @endforeach</ul>
  </div>
  <div class="col-md-6">
    <h4>Most Liked Videos</h4>
    <ul>@foreach($mostLiked as $v)
      <li>{{ $v->title }} — {{ $v->likes_count }} likes</li>
    @endforeach</ul>
  </div>
</div>

<canvas id="dailyViewsChart" height="100"></canvas>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const ctx = document.getElementById('dailyViewsChart').getContext('2d');
  new Chart(ctx, {
    type: 'line',
    data: {
      labels: {!! $dailyViews->pluck('day') !!},
      datasets: [{
        label: 'Daily Video Views',
        data: {!! $dailyViews->pluck('count') !!},
        borderColor: 'rgba(75, 192, 192, 1)',
        fill: false
      }]
    }
  });
</script>
@endpush


