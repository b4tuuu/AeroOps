<main class="container">
  <section class="page-heading"><div><p class="eyebrow">STATION OPERATIONS</p><h1>Operations overview</h1><p class="muted">A clear view of today's ground handling activity.</p></div><div class="date-chip"><?= date('D, d M Y') ?></div></section>
  <?php if (!$summary['connected']): ?><div class="notice"><strong>Database not connected.</strong> Configure <code>config/database.php</code> and import <code>database/schema.sql</code>. The dashboard is showing safe empty-state values.</div><?php endif; ?>
  <section class="metrics">
    <article class="metric"><div class="metric-label">Today's flights</div><div class="metric-value"><?= (int) $summary['flights'] ?></div><div class="metric-foot">Arrival & departure movements</div></article>
    <article class="metric"><div class="metric-label">Open tasks</div><div class="metric-value"><?= (int) $summary['open_tasks'] ?></div><div class="metric-foot">Pending or in progress</div></article>
    <article class="metric"><div class="metric-label">Active staff</div><div class="metric-value"><?= (int) $summary['staff'] ?></div><div class="metric-foot">Registered personnel</div></article>
    <article class="metric"><div class="metric-label">Available vehicles</div><div class="metric-value"><?= (int) $summary['vehicles'] ?></div><div class="metric-foot">Ready for assignment</div></article>
  </section>
  <section class="content-grid">
    <article class="panel"><div class="panel-heading"><div><p class="eyebrow">FLIGHT MOVEMENTS</p><h2>Upcoming flights</h2></div><span class="pill">Today</span></div>
      <?php if (!$summary['recent_flights']): ?><div class="empty-state"><div class="empty-icon">✈</div><h3>No flight movements yet</h3><p>Once flights are added, arrivals and departures will appear here.</p></div>
      <?php else: ?><div class="table-wrap"><table><thead><tr><th>Flight</th><th>Type</th><th>Route</th><th>Scheduled</th><th>Status</th></tr></thead><tbody><?php foreach ($summary['recent_flights'] as $flight): ?><tr><td class="flight-number"><?= \AeroOps\Core\View::e($flight['flight_number']) ?></td><td><?= \AeroOps\Core\View::e(ucfirst($flight['movement_type'])) ?></td><td><?= \AeroOps\Core\View::e($flight['origin_destination']) ?></td><td><?= \AeroOps\Core\View::e(date('H:i', strtotime($flight['scheduled_time']))) ?></td><td><span class="status"><?= \AeroOps\Core\View::e(str_replace('_', ' ', $flight['status'])) ?></span></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
    </article>
    <aside class="panel side-panel"><p class="eyebrow">WORKSPACE</p><h2>Station toolkit</h2><a class="tool-link" href="#flights"><span>✈</span><span><b>Flight board</b><small>Manage arrivals and departures</small></span><i>›</i></a><a class="tool-link" href="#tasks"><span>☷</span><span><b>Ground tasks</b><small>Track turnaround activities</small></span><i>›</i></a><a class="tool-link" href="#staff"><span>♙</span><span><b>Staff & vehicles</b><small>Manage operational resources</small></span><i>›</i></a><div class="roadmap-note"><b>Early access build</b><p>These modules are being implemented incrementally. This dashboard is the first working foundation.</p></div></aside>
  </section>
  <section class="bottom-note"><span class="signal"></span><span><b>Operational data notice</b> — Use synthetic data during development. Do not enter passenger personal data or confidential airline information.</span></section>
</main>
