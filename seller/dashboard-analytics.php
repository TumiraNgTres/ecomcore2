<?php require_once('header.php'); ?>

<?php
$seller_id = $_SESSION['seller']['seller_id'];

// Default period
$period_type = isset($_GET['period_type']) ? $_GET['period_type'] : 'last_30_days';
$custom_start = isset($_GET['custom_start']) ? $_GET['custom_start'] : null;
$custom_end = isset($_GET['custom_end']) ? $_GET['custom_end'] : null;
$granularity = isset($_GET['granularity']) ? $_GET['granularity'] : 'daily';
?>

<section class="content-header">
    <h1>Performance & Earnings Dashboard</h1>
</section>

<section class="content">
    <!-- Period Filter -->
    <div class="row">
        <div class="col-md-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Time Period</h3>
                </div>
                <div class="box-body">
                    <form method="GET" action="" id="periodForm" class="form-inline">
                        <div class="form-group">
                            <label>Quick Filters:</label>
                            <select name="period_type" id="period_type" class="form-control" style="margin-left: 10px;">
                                <option value="last_7_days" <?php echo $period_type == 'last_7_days' ? 'selected' : ''; ?>>Last 7 Days</option>
                                <option value="last_30_days" <?php echo $period_type == 'last_30_days' ? 'selected' : ''; ?>>Last 30 Days</option>
                                <option value="last_90_days" <?php echo $period_type == 'last_90_days' ? 'selected' : ''; ?>>Last 90 Days</option>
                                <option value="this_month" <?php echo $period_type == 'this_month' ? 'selected' : ''; ?>>This Month</option>
                                <option value="last_month" <?php echo $period_type == 'last_month' ? 'selected' : ''; ?>>Last Month</option>
                                <option value="this_quarter" <?php echo $period_type == 'this_quarter' ? 'selected' : ''; ?>>This Quarter</option>
                                <option value="last_quarter" <?php echo $period_type == 'last_quarter' ? 'selected' : ''; ?>>Last Quarter</option>
                                <option value="this_year" <?php echo $period_type == 'this_year' ? 'selected' : ''; ?>>This Year</option>
                                <option value="last_year" <?php echo $period_type == 'last_year' ? 'selected' : ''; ?>>Last Year</option>
                                <option value="custom" <?php echo $period_type == 'custom' ? 'selected' : ''; ?>>Custom Range</option>
                            </select>
                        </div>
                        <div class="form-group" id="customDateRange" style="display: <?php echo $period_type == 'custom' ? 'inline-block' : 'none'; ?>; margin-left: 15px;">
                            <label>From:</label>
                            <input type="date" name="custom_start" value="<?php echo $custom_start; ?>" class="form-control" style="margin-left: 5px;">
                            <label style="margin-left: 10px;">To:</label>
                            <input type="date" name="custom_end" value="<?php echo $custom_end; ?>" class="form-control" style="margin-left: 5px;">
                        </div>
                        <div class="form-group" style="margin-left: 15px;">
                            <label>Granularity:</label>
                            <select name="granularity" id="granularity" class="form-control" style="margin-left: 10px;">
                                <option value="daily" <?php echo $granularity == 'daily' ? 'selected' : ''; ?>>Daily</option>
                                <option value="weekly" <?php echo $granularity == 'weekly' ? 'selected' : ''; ?>>Weekly</option>
                                <option value="monthly" <?php echo $granularity == 'monthly' ? 'selected' : ''; ?>>Monthly</option>
                                <option value="quarterly" <?php echo $granularity == 'quarterly' ? 'selected' : ''; ?>>Quarterly</option>
                                <option value="yearly" <?php echo $granularity == 'yearly' ? 'selected' : ''; ?>>Yearly</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary" style="margin-left: 15px;">Apply</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Key Metrics Overview -->
    <div class="row" id="metricsOverview">
        <!-- Revenue Card -->
        <div class="col-lg-3 col-xs-6">
            <div class="small-box bg-green">
                <div class="inner">
                    <h3 id="revenueValue">₱0.00</h3>
                    <p>Total Revenue</p>
                    <small id="revenueTrend" style="color: #fff;"></small>
                </div>
                <div class="icon">
                    <i class="ionicons ion-cash"></i>
                </div>
            </div>
        </div>

        <!-- CAC Card -->
        <div class="col-lg-3 col-xs-6">
            <div class="small-box bg-yellow">
                <div class="inner">
                    <h3 id="cacValue">₱0.00</h3>
                    <p>Customer Acquisition Cost</p>
                    <small id="cacTrend" style="color: #fff;"></small>
                </div>
                <div class="icon">
                    <i class="ionicons ion-person-add"></i>
                </div>
            </div>
        </div>

        <!-- CLV Card -->
        <div class="col-lg-3 col-xs-6">
            <div class="small-box bg-aqua">
                <div class="inner">
                    <h3 id="clvValue">₱0.00</h3>
                    <p>Customer Lifetime Value</p>
                    <small id="clvTrend" style="color: #fff;"></small>
                </div>
                <div class="icon">
                    <i class="ionicons ion-stats-bars"></i>
                </div>
            </div>
        </div>

        <!-- Conversion Rate Card -->
        <div class="col-lg-3 col-xs-6">
            <div class="small-box bg-blue">
                <div class="inner">
                    <h3 id="conversionValue">0%</h3>
                    <p>Conversion Rate</p>
                    <small id="conversionTrend" style="color: #fff;"></small>
                </div>
                <div class="icon">
                    <i class="ionicons ion-arrow-graph-up-right"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Metrics Row -->
    <div class="row">
        <!-- Churn Rate -->
        <div class="col-lg-3 col-xs-6">
            <div class="small-box bg-red">
                <div class="inner">
                    <h3 id="churnValue">0%</h3>
                    <p>Churn Rate</p>
                    <small id="churnTrend" style="color: #fff;"></small>
                </div>
                <div class="icon">
                    <i class="ionicons ion-close-circled"></i>
                </div>
            </div>
        </div>

        <!-- Retention Rate -->
        <div class="col-lg-3 col-xs-6">
            <div class="small-box bg-green">
                <div class="inner">
                    <h3 id="retentionValue">0%</h3>
                    <p>Customer Retention</p>
                    <small id="retentionTrend" style="color: #fff;"></small>
                </div>
                <div class="icon">
                    <i class="ionicons ion-ios-people"></i>
                </div>
            </div>
        </div>

        <!-- CSAT -->
        <div class="col-lg-3 col-xs-6">
            <div class="small-box bg-purple">
                <div class="inner">
                    <h3 id="csatValue">0.0</h3>
                    <p>CSAT Score</p>
                    <small id="csatTrend" style="color: #fff;"></small>
                </div>
                <div class="icon">
                    <i class="ionicons ion-happy"></i>
                </div>
            </div>
        </div>

        <!-- NPS -->
        <div class="col-lg-3 col-xs-6">
            <div class="small-box bg-teal">
                <div class="inner">
                    <h3 id="npsValue">0</h3>
                    <p>Net Promoter Score</p>
                    <small id="npsTrend" style="color: #fff;"></small>
                </div>
                <div class="icon">
                    <i class="ionicons ion-thumbsup"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row">
        <!-- Revenue Chart -->
        <div class="col-md-12">
            <div class="box box-info">
                <div class="box-header with-border">
                    <h3 class="box-title">Revenue & Orders Trend</h3>
                </div>
                <div class="box-body" id="revenueChartContainer">
                    <canvas id="revenueChart" style="height: 300px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Conversion Funnel -->
        <div class="col-md-6">
            <div class="box box-warning">
                <div class="box-header with-border">
                    <h3 class="box-title">Conversion Funnel</h3>
                </div>
                <div class="box-body" id="funnelChartContainer">
                    <canvas id="funnelChart" style="height: 300px;"></canvas>
                </div>
            </div>
        </div>

        <!-- Customer Analytics -->
        <div class="col-md-6">
            <div class="box box-success">
                <div class="box-header with-border">
                    <h3 class="box-title">Customer Analytics</h3>
                </div>
                <div class="box-body" id="customerChartContainer">
                    <canvas id="customerChart" style="height: 300px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Metrics Row -->
    <div class="row">
        <!-- Abandoned Cart Rate -->
        <div class="col-md-4">
            <div class="info-box">
                <span class="info-box-icon bg-yellow"><i class="ionicons ion-ios-cart"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Abandoned Cart Rate</span>
                    <span class="info-box-number" id="abandonedCartValue">0%</span>
                    <small id="abandonedCartTrend"></small>
                </div>
            </div>
        </div>

        <!-- Order Completion Rate -->
        <div class="col-md-4">
            <div class="info-box">
                <span class="info-box-icon bg-green"><i class="ionicons ion-checkmark-circled"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Order Completion Rate</span>
                    <span class="info-box-number" id="orderCompletionValue">0%</span>
                    <small id="orderCompletionTrend"></small>
                </div>
            </div>
        </div>

        <!-- Refund/Return Rate -->
        <div class="col-md-4">
            <div class="info-box">
                <span class="info-box-icon bg-red"><i class="ionicons ion-ios-undo"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Refund/Return Rate</span>
                    <span class="info-box-number" id="refundReturnValue">0%</span>
                    <small id="refundReturnTrend"></small>
                </div>
            </div>
        </div>
    </div>

    <!-- Social Media Performance -->
    <div class="row">
        <div class="col-md-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Social Media Performance</h3>
                </div>
                <div class="box-body">
                    <div id="socialMediaContent">
                        <p class="text-center">Loading social media data...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- AI Insights Panel -->
    <div class="row">
        <div class="col-md-12">
            <div class="box box-danger">
                <div class="box-header with-border">
                    <h3 class="box-title">AI Insights & Recommendations</h3>
                    <div class="box-tools pull-right">
                        <a href="dashboard-ai-insights.php" class="btn btn-sm btn-default">View All Insights</a>
                    </div>
                </div>
                <div class="box-body" id="aiInsightsContent">
                    <p class="text-center">Loading AI insights...</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once('footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(document).ready(function() {
    // Show/hide custom date range
    $('#period_type').change(function() {
        if ($(this).val() == 'custom') {
            $('#customDateRange').show();
        } else {
            $('#customDateRange').hide();
        }
    });

    // Load metrics
    loadMetrics();
    loadCharts();

    // Auto-refresh every 5 minutes
    setInterval(function() {
        loadMetrics();
        loadCharts();
    }, 300000);
});

function loadMetrics() {
    var periodType = $('#period_type').val();
    var customStart = $('input[name="custom_start"]').val();
    var customEnd = $('input[name="custom_end"]').val();
    var granularity = $('#granularity').val();

    $.ajax({
        url: 'dashboard-analytics-api.php',
        type: 'GET',
        data: {
            action: 'get_metrics',
            period_type: periodType,
            custom_start: customStart,
            custom_end: customEnd,
            granularity: granularity
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                updateMetrics(response);
            } else {
                console.error('API Error:', response.error);
                alert('Error loading metrics: ' + (response.error || 'Unknown error'));
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', status, error);
            console.error('Response:', xhr.responseText);
            alert('Error loading metrics. Please check the browser console for details.');
        }
    });
}

function updateMetrics(data) {
    var metrics = data.metrics;
    var trends = data.trends;
    var revenue = data.revenue;

    // Update revenue
    $('#revenueValue').text('₱' + parseFloat(revenue.total).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
    updateTrend('revenueTrend', revenue.trend);

    // Update CAC
    $('#cacValue').text('₱' + parseFloat(metrics.cac).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
    updateTrend('cacTrend', trends.cac);

    // Update CLV
    $('#clvValue').text('₱' + parseFloat(metrics.clv).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
    updateTrend('clvTrend', trends.clv);

    // Update Conversion Rate
    $('#conversionValue').text(parseFloat(metrics.conversion_rate).toFixed(2) + '%');
    updateTrend('conversionTrend', trends.conversion_rate);

    // Update Churn Rate
    $('#churnValue').text(parseFloat(metrics.churn_rate).toFixed(2) + '%');
    updateTrend('churnTrend', trends.churn_rate);

    // Update Retention Rate
    $('#retentionValue').text(parseFloat(metrics.customer_retention_rate).toFixed(2) + '%');
    updateTrend('retentionTrend', trends.customer_retention_rate);

    // Update CSAT
    $('#csatValue').text(parseFloat(metrics.csat).toFixed(1));
    updateTrend('csatTrend', trends.csat);

    // Update NPS
    $('#npsValue').text(parseInt(metrics.nps));
    updateTrend('npsTrend', trends.nps);

    // Update Abandoned Cart Rate
    $('#abandonedCartValue').text(parseFloat(metrics.abandoned_cart_rate).toFixed(2) + '%');
    updateTrend('abandonedCartTrend', trends.abandoned_cart_rate);

    // Update Order Completion Rate
    $('#orderCompletionValue').text(parseFloat(metrics.order_completion_rate).toFixed(2) + '%');
    updateTrend('orderCompletionTrend', trends.order_completion_rate);

    // Update Refund/Return Rate
    $('#refundReturnValue').text(parseFloat(metrics.refund_return_rate).toFixed(2) + '%');
    updateTrend('refundReturnTrend', trends.refund_return_rate);
}

function updateTrend(elementId, trend) {
    var trendElement = $('#' + elementId);
    if (trend > 0) {
        trendElement.html('<i class="fa fa-arrow-up"></i> ' + Math.abs(trend).toFixed(2) + '%');
        trendElement.css('color', '#4caf50');
    } else if (trend < 0) {
        trendElement.html('<i class="fa fa-arrow-down"></i> ' + Math.abs(trend).toFixed(2) + '%');
        trendElement.css('color', '#f44336');
    } else {
        trendElement.html('<i class="fa fa-minus"></i> 0%');
        trendElement.css('color', '#ff9800');
    }
}

function loadCharts() {
    var periodType = $('#period_type').val();
    var customStart = $('input[name="custom_start"]').val();
    var customEnd = $('input[name="custom_end"]').val();
    var granularity = $('#granularity').val();

    // Load revenue chart
    $.ajax({
        url: 'dashboard-analytics-api.php',
        type: 'GET',
        data: {
            action: 'get_revenue_chart',
            period_type: periodType,
            custom_start: customStart,
            custom_end: customEnd,
            granularity: granularity
        },
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data) {
                drawRevenueChart(response.data);
            } else {
                console.error('Chart Error:', response.error);
            }
        },
        error: function(xhr, status, error) {
            console.error('Revenue Chart Error:', status, error);
        }
    });

    // Load conversion funnel
    $.ajax({
        url: 'dashboard-analytics-api.php',
        type: 'GET',
        data: {
            action: 'get_conversion_funnel',
            period_type: periodType,
            custom_start: customStart,
            custom_end: customEnd
        },
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data) {
                drawFunnelChart(response.data);
            } else {
                console.error('Funnel Chart Error:', response.error);
            }
        },
        error: function(xhr, status, error) {
            console.error('Funnel Chart Error:', status, error);
        }
    });

    // Load customer analytics
    $.ajax({
        url: 'dashboard-analytics-api.php',
        type: 'GET',
        data: {
            action: 'get_customer_analytics',
            period_type: periodType,
            custom_start: customStart,
            custom_end: customEnd
        },
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data) {
                drawCustomerChart(response.data);
            } else {
                console.error('Customer Chart Error:', response.error);
            }
        },
        error: function(xhr, status, error) {
            console.error('Customer Chart Error:', status, error);
        }
    });

    // Load social media
    $.ajax({
        url: 'dashboard-analytics-api.php',
        type: 'GET',
        data: {
            action: 'get_social_media',
            period_type: periodType,
            custom_start: customStart,
            custom_end: customEnd
        },
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data) {
                displaySocialMedia(response.data);
            } else {
                console.error('Social Media Error:', response.error);
            }
        },
        error: function(xhr, status, error) {
            console.error('Social Media Error:', status, error);
        }
    });
}

var revenueChart = null;
function drawRevenueChart(data) {
    var container = document.getElementById('revenueChartContainer');
    if (!container) return;

    if (!data || !data.labels || data.labels.length === 0) {
        container.innerHTML = '<p class="text-center text-muted">No revenue data available for the selected period.</p>';
        if (revenueChart) {
            revenueChart.destroy();
            revenueChart = null;
        }
        return;
    }
    
    if (!document.getElementById('revenueChart')) {
        container.innerHTML = '<canvas id="revenueChart" style="height: 300px;"></canvas>';
    }
    var ctx = document.getElementById('revenueChart').getContext('2d');
    
    if (revenueChart) {
        revenueChart.destroy();
    }
    
    revenueChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: data.labels,
            datasets: [{
                label: 'Revenue',
                data: data.revenue,
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.1,
                yAxisID: 'y'
            }, {
                label: 'Orders',
                data: data.orders,
                borderColor: 'rgb(255, 99, 132)',
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                tension: 0.1,
                yAxisID: 'y1'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    beginAtZero: true
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    beginAtZero: true,
                    grid: {
                        drawOnChartArea: false
                    }
                }
            }
        }
    });
}

var funnelChart = null;
function drawFunnelChart(data) {
    var container = document.getElementById('funnelChartContainer');
    if (!container) return;

    if (!data) {
        container.innerHTML = '<p class="text-center text-muted">No conversion funnel data available.</p>';
        if (funnelChart) {
            funnelChart.destroy();
            funnelChart = null;
        }
        return;
    }

    if (!document.getElementById('funnelChart')) {
        container.innerHTML = '<canvas id="funnelChart" style="height: 300px;"></canvas>';
    }
    var ctx = document.getElementById('funnelChart').getContext('2d');
    
    if (funnelChart) {
        funnelChart.destroy();
    }
    
    funnelChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Visitors', 'Carts Created', 'Orders Started', 'Orders Completed'],
            datasets: [{
                label: 'Conversion Funnel',
                data: [data.visitors, data.carts_created, data.orders_started, data.orders_completed],
                backgroundColor: [
                    'rgba(54, 162, 235, 0.6)',
                    'rgba(255, 206, 86, 0.6)',
                    'rgba(255, 99, 132, 0.6)',
                    'rgba(75, 192, 192, 0.6)'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}

var customerChart = null;
function drawCustomerChart(data) {
    var container = document.getElementById('customerChartContainer');
    if (!container) return;

    if (!data || (data.new_customers === 0 && data.returning_customers === 0)) {
        container.innerHTML = '<p class="text-center text-muted">No customer data available for the selected period.</p>';
        if (customerChart) {
            customerChart.destroy();
            customerChart = null;
        }
        return;
    }
    
    if (!document.getElementById('customerChart')) {
        container.innerHTML = '<canvas id="customerChart" style="height: 300px;"></canvas>';
    }
    var ctx = document.getElementById('customerChart').getContext('2d');
    
    if (customerChart) {
        customerChart.destroy();
    }
    
    customerChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['New Customers', 'Returning Customers'],
            datasets: [{
                data: [data.new_customers, data.returning_customers],
                backgroundColor: [
                    'rgba(54, 162, 235, 0.6)',
                    'rgba(75, 192, 192, 0.6)'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
}

function displaySocialMedia(data) {
    var html = '<div class="row">';
    
    if (Object.keys(data).length === 0) {
        html += '<div class="col-md-12"><p class="text-center text-muted">No social media data available. <a href="dashboard-social-media.php">Add social media metrics</a></p></div>';
    } else {
        for (var platform in data) {
            html += '<div class="col-md-3">';
            html += '<div class="info-box">';
            html += '<span class="info-box-icon bg-blue"><i class="fa fa-' + platform.toLowerCase() + '"></i></span>';
            html += '<div class="info-box-content">';
            html += '<span class="info-box-text">' + platform + '</span>';
            html += '<span class="info-box-number">' + data[platform].followers.toLocaleString() + '</span>';
            html += '<small>Followers</small>';
            html += '</div></div></div>';
        }
    }
    
    html += '</div>';
    $('#socialMediaContent').html(html);
}

// Load AI insights
$.ajax({
    url: 'dashboard-ai-insights.php',
    type: 'GET',
    data: { action: 'get_recent', limit: 5 },
    success: function(response) {
        $('#aiInsightsContent').html(response);
    },
    error: function(xhr, status, error) {
        console.error('AI Insights Error:', status, error);
        $('#aiInsightsContent').html('<p class="text-center text-muted">Unable to load AI insights. <a href="dashboard-ai-insights.php">View all insights</a></p>');
    }
});
</script>

