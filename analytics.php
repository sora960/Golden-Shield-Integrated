<?php
require_once 'config/database.php';
require_once 'includes/auth-check.php';
require_once 'includes/pihole-api.php';

// Get Pi-hole statistics with error handling
$piHoleStats = getPiHoleHistory();
$piHoleData = ($piHoleStats['success'] && isset($piHoleStats['data'])) ? $piHoleStats['data'] : null;

// Get all queries
$queriesResponse = getAllQueries(20000);
$queriesData = ($queriesResponse['success'] && isset($queriesResponse['data'])) ? $queriesResponse['data'] : null;

// Prepare data for charts
$chartLabels = [];
$chartQueries = [];
$chartBlocked = [];
$chartCached = [];
$chartForwarded = [];

$allQueries = [];
if ($queriesData && isset($queriesData['queries']) && is_array($queriesData['queries'])) {
    $allQueries = $queriesData['queries'];
}

// Add pagination for queries table
$queriesPerPage = 1000;
$totalQueries = count($allQueries);
$totalPages = ceil($totalQueries / $queriesPerPage);
$currentPage = isset($_GET['qpage']) ? max(1, min($totalPages, intval($_GET['qpage']))) : 1;
$startIndex = ($currentPage - 1) * $queriesPerPage;
$paginatedQueries = array_slice($allQueries, $startIndex, $queriesPerPage);

// Get data for different time ranges
$timeRanges = [
    '7days' => strtotime('-7 days'),
    '30days' => strtotime('-30 days'),
    '90days' => strtotime('-90 days')
];

$selectedRange = isset($_GET['range']) && array_key_exists($_GET['range'], $timeRanges) ? $_GET['range'] : '7days';
$startTime = $timeRanges[$selectedRange];

if ($piHoleData && isset($piHoleData['history']) && is_array($piHoleData['history'])) {
    $filteredData = [];
    
    foreach ($piHoleData['history'] as $entry) {
        if (isset($entry['timestamp']) && $entry['timestamp'] >= $startTime) {
            $date = date('Y-m-d', $entry['timestamp']);
            if (!isset($filteredData[$date])) {
                $filteredData[$date] = [
                    'total' => 0,
                    'blocked' => 0,
                    'cached' => 0,
                    'forwarded' => 0
                ];
            }
            
            $filteredData[$date]['total'] += isset($entry['total']) ? (int)$entry['total'] : 0;
            $filteredData[$date]['blocked'] += isset($entry['blocked']) ? (int)$entry['blocked'] : 0;
            $filteredData[$date]['cached'] += isset($entry['cached']) ? (int)$entry['cached'] : 0;
            $filteredData[$date]['forwarded'] += isset($entry['forwarded']) ? (int)$entry['forwarded'] : 0;
        }
    }
    
    // Prepare chart data
    $counter = 0;
    $maxEntries = $selectedRange === '7days' ? 7 : ($selectedRange === '30days' ? 30 : 90);
    
    foreach ($filteredData as $date => $data) {
        if ($counter >= $maxEntries) break;
        
        $chartLabels[] = date('M j', strtotime($date));
        $chartQueries[] = $data['total'];
        $chartBlocked[] = $data['blocked'];
        $chartCached[] = $data['cached'];
        $chartForwarded[] = $data['forwarded'];
        
        $counter++;
    }
    
    // Reverse to show chronological order
    $chartLabels = array_reverse($chartLabels);
    $chartQueries = array_reverse($chartQueries);
    $chartBlocked = array_reverse($chartBlocked);
    $chartCached = array_reverse($chartCached);
    $chartForwarded = array_reverse($chartForwarded);
}

// Get top blocked domains
$topBlocked = [];
if ($piHoleData && isset($piHoleData['top_queries'])) {
    $topBlocked = array_slice($piHoleData['top_queries'], 0, 10);
}

// Get top clients
$topClients = [];
if ($piHoleData && isset($piHoleData['top_clients'])) {
    $topClients = array_slice($piHoleData['top_clients'], 0, 10);
}

// Calculate today's totals for summary cards
$todayBlocked = 0;
$todayQueries = 0;
$todayCached = 0;
$todayForwarded = 0;

if ($piHoleData && isset($piHoleData['history']) && is_array($piHoleData['history'])) {
    $today = strtotime('today');
    
    foreach ($piHoleData['history'] as $entry) {
        if (isset($entry['timestamp']) && $entry['timestamp'] >= $today) {
            $todayBlocked += isset($entry['blocked']) ? (int)$entry['blocked'] : 0;
            $todayQueries += isset($entry['total']) ? (int)$entry['total'] : 0;
            $todayCached += isset($entry['cached']) ? (int)$entry['cached'] : 0;
            $todayForwarded += isset($entry['forwarded']) ? (int)$entry['forwarded'] : 0;
        }
    }
}

// Calculate percentages
$adsPercentageToday = $todayQueries > 0 ? ($todayBlocked / $todayQueries) * 100 : 0;
$cachePercentageToday = $todayQueries > 0 ? ($todayCached / $todayQueries) * 100 : 0;

// Calculate totals for the selected range
$rangeBlocked = array_sum($chartBlocked);
$rangeQueries = array_sum($chartQueries);
$rangeCached = array_sum($chartCached);
$rangeForwarded = array_sum($chartForwarded);

$adsPercentageRange = $rangeQueries > 0 ? ($rangeBlocked / $rangeQueries) * 100 : 0;
$cachePercentageRange = $rangeQueries > 0 ? ($rangeCached / $rangeQueries) * 100 : 0;

// Get Pi-hole status
$piHoleStatus = getPiHoleStatus();
$status = ($piHoleStatus['success'] && isset($piHoleStatus['status'])) ? $piHoleStatus['status'] : 'unknown';
?>

<?php include 'includes/header.php'; ?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h2"><i class="fas fa-chart-area me-2 text-purple"></i>Analytics & Reports</h1>
                <div>
                    <div class="dropdown d-inline-block">
                        <button class="btn btn-purple dropdown-toggle" type="button" id timeRangeDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-calendar me-2"></i>
                            <?php 
                            echo $selectedRange === '7days' ? 'Last 7 Days' : 
                                 ($selectedRange === '30days' ? 'Last 30 Days' : 'Last 90 Days'); 
                            ?>
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="timeRangeDropdown">
                            <li><a class="dropdown-item" href="?range=7days">Last 7 Days</a></li>
                            <li><a class="dropdown-item" href="?range=30days">Last 30 Days</a></li>
                            <li><a class="dropdown-item" href="?range=90days">Last 90 Days</a></li>
                        </ul>
                    </div>
                    <a href="dashboard.php" class="btn btn-outline-purple ms-2">
                        <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Summary Cards -->
    <div class="row mt-4">
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="card-icon">
                        <i class="fas fa-server text-info"></i>
                    </div>
                    <h5 class="card-title">Total Queries</h5>
                    <p class="display-4"><?php echo number_format($rangeQueries); ?></p>
                    <p class="small">Today: <?php echo number_format($todayQueries); ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="card-icon">
                        <i class="fas fa-ban text-danger"></i>
                    </div>
                    <h5 class="card-title">Blocked Queries</h5>
                    <p class="display-4"><?php echo number_format($rangeBlocked); ?></p>
                    <p class="small">
                        <?php echo number_format($adsPercentageRange, 1); ?>% of traffic
                        <br>Today: <?php echo number_format($todayBlocked); ?>
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="card-icon">
                        <i class="fas fa-bolt text-success"></i>
                    </div>
                    <h5 class="card-title">Cached Queries</h5>
                    <p class="display-4"><?php echo number_format($rangeCached); ?></p>
                    <p class="small">
                        <?php echo number_format($cachePercentageRange, 1); ?>% of traffic
                        <br>Today: <?php echo number_format($todayCached); ?>
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="card-icon">
                        <i class="fas fa-share text-warning"></i>
                    </div>
                    <h5 class="card-title">Forwarded Queries</h5>
                    <p class="display-4"><?php echo number_format($rangeForwarded); ?></p>
                    <p class="small">Today: <?php echo number_format($todayForwarded); ?></p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Charts Section -->
    <div class="row mt-4">
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">DNS Query Analytics</h5>
                </div>
                <div class="card-body">
                    <canvas id="queryChart" height="300"></canvas>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Query Distribution</h5>
                </div>
                <div class="card-body">
                    <canvas id="queryPieChart" height="250"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Performance Metrics -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Performance Metrics</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3 col-6 mb-3">
                            <div class="metric-card text-center p-3 shadow-sm rounded bg-white">
                                <h6 class="fw-bold">Block Rate</h6>
                                <i class="fas fa-shield-alt fa-2x text-danger my-2"></i>
                                <p class="mt-2 mb-0">
                                    <?php echo number_format($adsPercentageRange, 1); ?>%
                                    <br><small class="text-muted">of all queries</small>
                                </p>
                            </div>
                        </div>

                        <div class="col-md-3 col-6 mb-3">
                            <div class="metric-card text-center p-3 shadow-sm rounded bg-white">
                                <h6 class="fw-bold">Cache Hit Rate</h6>
                                <i class="fas fa-database fa-2x text-primary my-2"></i>
                                <p class="mt-2 mb-0">
                                    <?php echo number_format($cachePercentageRange, 1); ?>%
                                    <br><small class="text-muted">of all queries</small>
                                </p>
                            </div>
                        </div>

                        <div class="col-md-3 col-6 mb-3">
                            <div class="metric-card text-center p-3 shadow-sm rounded bg-white">
                                <h6 class="fw-bold">Avg Queries/Day</h6>
                                <i class="fas fa-chart-line fa-2x text-success my-2"></i>
                                <h2 class="text-purple mb-1">
                                    <?php echo number_format($rangeQueries / max(1, count($chartQueries))); ?>
                                </h2>
                                <p class="small text-muted">Based on <?php echo count($chartQueries); ?> days</p>
                            </div>
                        </div>

                        <div class="col-md-3 col-6 mb-3">
                            <div class="metric-card text-center p-3 shadow-sm rounded bg-white">
                                <h6 class="fw-bold">Peak Queries</h6>
                                <i class="fas fa-bolt fa-2x text-warning my-2"></i>
                                <h2 class="text-purple mb-1">
                                    <?php echo !empty($chartQueries) ? number_format(max($chartQueries)) : 0; ?>
                                </h2>
                                <p class="small text-muted">Highest daily volume</p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Queries Table Section -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">All Queries</h5>
                <div>
                    <span class="badge bg-purple"><?php echo $totalQueries; ?> total queries</span>
                </div>
            </div>
            <div class="card-body">
                <!-- Search Filter -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" id="querySearch" class="form-control" placeholder="Search domains, clients, or types...">
                            <button class="btn btn-outline-secondary" type="button" id="clearSearch">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select id="statusFilter" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="blocked">Blocked</option>
                            <option value="cached">Cached</option>
                            <option value="forwarded">Forwarded</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select id="sortBy" class="form-select">
                            <option value="timestamp-desc">Newest First</option>
                            <option value="timestamp-asc">Oldest First</option>
                            <option value="domain">Domain A-Z</option>
                            <option value="domain-desc">Domain Z-A</option>
                        </select>
                    </div>
                </div>
                
    <?php
// Fetch seniors (put this before the foreach loop)
$seniors = [];
$stmt = $pdo->query("SELECT ip_address, first_name, last_name FROM senior_citizens");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $seniors[$row['ip_address']] = $row['first_name'] . ' ' . $row['last_name'];
}
?>

<?php if (!empty($paginatedQueries)): ?>
    <div class="table-responsive">
        <table class="table table-hover table-striped" id="queriesTable">
            <thead>
                <tr>
                    <th>Timestamp</th>
                    <th>Domain</th>
                    <th>Client</th>
                    <th>Type</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($paginatedQueries as $query): ?>
                    <tr>
                        <td data-sort="<?php echo isset($query['timestamp']) ? $query['timestamp'] : 0; ?>">
                            <?php echo isset($query['time']) ? date('Y-m-d H:i:s', $query['time']) : 'N/A'; ?>
                        </td>
                        <td><?php echo isset($query['domain']) ? htmlspecialchars($query['domain']) : 'N/A'; ?></td>
                        <td>
                            <?php 
                                $ip = isset($query['client']['ip']) ? $query['client']['ip'] : null;
                                if ($ip && isset($seniors[$ip])) {
                                    echo htmlspecialchars($seniors[$ip]);
                                } else {
                                    echo $ip ? htmlspecialchars($ip) : 'N/A';
                                }
                            ?>
                        </td>
                        <td>
                            <?php if (isset($query['type'])): ?>
                                <span class="badge bg-info"><?php echo $query['type']; ?></span>
                            <?php else: ?>
                                N/A
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (isset($query['status'])): ?>
                                <?php if ($query['status'] === 'REGEX' || $query['status'] === 'GRAVITY'): ?>
                                    <span class="badge bg-danger">Blocked</span>
                                <?php elseif ($query['status'] === 'CACHE'): ?>
                                    <span class="badge bg-success">Cached</span>
                                <?php elseif ($query['status'] === 'FORWARDED'): ?>
                                    <span class="badge bg-primary">Forwarded</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Cached</span>
                                <?php endif; ?>
                            <?php else: ?>
                                N/A
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>


                    
                    <!-- Results count -->
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div id="resultsCount" class="text-muted">
                            Showing <?php echo count($paginatedQueries); ?> of <?php echo $totalQueries; ?> queries
                        </div>
                        
                        <!-- Pagination -->
                        <?php if ($totalPages > 1): ?>
                            <nav aria-label="Queries pagination">
                                <ul class="pagination justify-content-center">
                                    <?php if ($currentPage > 1): ?>
                                        <li class="page-item">
                                            <a class="page-link" href="?range=<?php echo $selectedRange; ?>&qpage=<?php echo $currentPage - 1; ?>#queries-table" aria-label="Previous">
                                                <span aria-hidden="true">&laquo;</span>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                    
                                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                        <li class="page-item <?php echo $i === $currentPage ? 'active' : ''; ?>">
                                            <a class="page-link" href="?range=<?php echo $selectedRange; ?>&qpage=<?php echo $i; ?>#queries-table"><?php echo $i; ?></a>
                                        </li>
                                    <?php endfor; ?>
                                    
                                    <?php if ($currentPage < $totalPages): ?>
                                        <li class="page-item">
                                            <a class="page-link" href="?range=<?php echo $selectedRange; ?>&qpage=<?php echo $currentPage + 1; ?>#queries-table" aria-label="Next">
                                                <span aria-hidden="true">&raquo;</span>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </nav>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info mb-0">
                        <i class="fas fa-info-circle me-2"></i>No queries found or unable to retrieve query data.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

</div>

<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gauge-chart@0.3.0/dist/gauge.min.js"></script>

<style>
.stats-card {
    transition: all 0.3s ease;
}

.stats-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}

.metric-card {
    padding: 10px;
}

.gauge {
    width: 100%;
    height: 100px;
}

.card-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background-color: rgba(111, 66, 193, 0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 15px;
}

.card-icon i {
    font-size: 1.5rem;
    color: #6f42c1;
}
</style>

<script>
// Wait for the DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    // Line Chart for Query Analytics
    const queryCtx = document.getElementById('queryChart').getContext('2d');
    const queryChart = new Chart(queryCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($chartLabels); ?>,
            datasets: [
                {
                    label: 'Total Queries',
                    data: <?php echo json_encode($chartQueries); ?>,
                    borderColor: '#6f42c1',
                    backgroundColor: 'rgba(111, 66, 193, 0.1)',
                    tension: 0.3,
                    fill: true,
                    borderWidth: 2
                },
                {
                    label: 'Blocked Queries',
                    data: <?php echo json_encode($chartBlocked); ?>,
                    borderColor: '#dc3545',
                    backgroundColor: 'rgba(220, 53, 69, 0.1)',
                    tension: 0.3,
                    fill: true,
                    borderWidth: 2
                },
                {
                    label: 'Cached Queries',
                    data: <?php echo json_encode($chartCached); ?>,
                    borderColor: '#20c997',
                    backgroundColor: 'rgba(32, 201, 151, 0.1)',
                    tension: 0.3,
                    fill: true,
                    borderWidth: 2
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'DNS Query History'
                },
                tooltip: {
                    mode: 'index',
                    intersect: false
                }
            },
            scales: {
                x: {
                    display: true,
                    title: {
                        display: true,
                        text: 'Date'
                    }
                },
                y: {
                    display: true,
                    title: {
                        display: true,
                        text: 'Number of Queries'
                    },
                    beginAtZero: true
                }
            }
        }
    });

    // Pie Chart for Query Distribution
    const pieCtx = document.getElementById('queryPieChart').getContext('2d');
    const queryPieChart = new Chart(pieCtx, {
        type: 'doughnut',
        data: {
            labels: ['Blocked', 'Cached', 'Forwarded'],
            datasets: [{
                data: [
                    <?php echo $rangeBlocked; ?>,
                    <?php echo $rangeCached; ?>,
                    <?php echo $rangeForwarded; ?>
                ],
                backgroundColor: [
                    '#dc3545',
                    '#20c997',
                    '#0dcaf0'
                ],
                hoverOffset: 4,
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                },
                title: {
                    display: true,
                    text: 'Query Distribution'
                }
            }
        }
    });

    // Gauge Charts for Performance Metrics
    const blockRate = <?php echo $adsPercentageRange; ?>;
    const cacheRate = <?php echo $cachePercentageRange; ?>;
    
    // Create block gauge
    Gauge(document.getElementById('blockGauge'), {
        max: 100,
        value: blockRate,
        label: function(value) {
            return Math.round(value) + '%';
        },
        color: function(value) {
            if (value < 5) return '#198754';
            if (value < 10) return '#20c997';
            if (value < 15) return '#ffc107';
            if (value < 20) return '#fd7e14';
            return '#dc3545';
        }
    });
    
    // Create cache gauge
    Gauge(document.getElementById('cacheGauge'), {
        max: 100,
        value: cacheRate,
        label: function(value) {
            return Math.round(value) + '%';
        },
        color: function(value) {
            if (value < 20) return '#dc3545';
            if (value < 40) return '#fd7e14';
            if (value < 60) return '#ffc107';
            if (value < 80) return '#20c997';
            return '#198754';
        }
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle block domain buttons
    document.querySelectorAll('.block-domain-btn').forEach(button => {
        button.addEventListener('click', function() {
            const domain = this.getAttribute('data-domain');
            if (confirm(`Are you sure you want to block "${domain}"?`)) {
                // Send AJAX request to block the domain
                fetch('block-domain.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `domain=${encodeURIComponent(domain)}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(`Domain "${domain}" blocked successfully!`);
                        this.disabled = true;
                        this.innerHTML = '<i class="fas fa-check me-1"></i>Blocked';
                        this.classList.remove('btn-outline-purple');
                        this.classList.add('btn-success');
                    } else {
                        alert(`Error: ${data.message}`);
                    }
                })
                .catch(error => {
                    alert('Error blocking domain: ' + error);
                });
            }
        });
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('querySearch');
    const statusFilter = document.getElementById('statusFilter');
    const sortBy = document.getElementById('sortBy');
    const clearSearch = document.getElementById('clearSearch');
    const table = document.getElementById('queriesTable');
    const resultsCount = document.getElementById('resultsCount');
    const rows = table.querySelectorAll('tbody tr');
    const totalRows = rows.length;
    
    // Update results count
    function updateResultsCount(visibleCount) {
        resultsCount.textContent = `Showing ${visibleCount} of ${totalRows} queries on this page`;
    }
    
    // Filter function
    function filterTable() {
        const searchText = searchInput.value.toLowerCase();
        const statusValue = statusFilter.value;
        let visibleCount = 0;
        
        rows.forEach(row => {
            const domain = row.cells[1].textContent.toLowerCase();
            const client = row.cells[2].textContent.toLowerCase();
            const type = row.cells[3].textContent.toLowerCase();
            const status = row.cells[4].textContent.toLowerCase();
            
            const matchesSearch = domain.includes(searchText) || 
                                client.includes(searchText) || 
                                type.includes(searchText);
            
            const matchesStatus = !statusValue || 
                                (statusValue === 'blocked' && status.includes('blocked')) ||
                                (statusValue === 'cached' && status.includes('cached')) ||
                                (statusValue === 'forwarded' && status.includes('forwarded'));
            
            if (matchesSearch && matchesStatus) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });
        
        updateResultsCount(visibleCount);
        sortTable(); // Apply sorting after filtering
    }
    
    // Sort function
    function sortTable() {
        const sortValue = sortBy.value;
        const tbody = table.querySelector('tbody');
        const rowsArray = Array.from(rows).filter(row => row.style.display !== 'none');
        
        rowsArray.sort((a, b) => {
            switch(sortValue) {
                case 'timestamp-desc':
                    return parseInt(b.cells[0].getAttribute('data-sort')) - parseInt(a.cells[0].getAttribute('data-sort'));
                case 'timestamp-asc':
                    return parseInt(a.cells[0].getAttribute('data-sort')) - parseInt(b.cells[0].getAttribute('data-sort'));
                case 'domain':
                    return a.cells[1].textContent.localeCompare(b.cells[1].textContent);
                case 'domain-desc':
                    return b.cells[1].textContent.localeCompare(a.cells[1].textContent);
                default:
                    return 0;
            }
        });
        
        // Remove all rows and re-add them in sorted order
        rowsArray.forEach(row => tbody.appendChild(row));
    }
    
    // Event listeners
    searchInput.addEventListener('input', filterTable);
    statusFilter.addEventListener('change', filterTable);
    sortBy.addEventListener('change', sortTable);
    
    clearSearch.addEventListener('click', function() {
        searchInput.value = '';
        filterTable();
    });
    
    // Initialize results count
    updateResultsCount(totalRows);
    
    // Handle block domain buttons
    document.querySelectorAll('.block-domain-btn').forEach(button => {
        button.addEventListener('click', function() {
            const domain = this.getAttribute('data-domain');
            if (confirm(`Are you sure you want to block "${domain}"?`)) {
                // Send AJAX request to block the domain
                fetch('block-domain.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `domain=${encodeURIComponent(domain)}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(`Domain "${domain}" blocked successfully!`);
                        this.disabled = true;
                        this.innerHTML = '<i class="fas fa-check me-1"></i>Blocked';
                        this.classList.remove('btn-outline-purple');
                        this.classList.add('btn-success');
                    } else {
                        alert(`Error: ${data.message}`);
                    }
                })
                .catch(error => {
                    alert('Error blocking domain: ' + error);
                });
            }
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>