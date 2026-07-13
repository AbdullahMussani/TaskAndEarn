@extends('layouts.user')

@section('content')
    @php
        $referralsAdminView = session('back_to_admin') && session('Admin_Id');
        $referralsDateColIndex = $referralsAdminView ? 12 : 11;
    @endphp
    {{-- DataTables CSS --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">

    <style>
        /* -------------------------------
                            REFERRAL CARD – NEW DESIGN
                         --------------------------------*/
        .ref-card {
            background: #111;
            border: 1px solid #222;
            padding: 20px;
            border-radius: 10px;
            color: #ddd;
            height: 100%;
        }

        .ref-card-head {
            font-size: 18px;
            font-weight: 600;
            color: #fff;
        }

        .ref-card-desc p {
            margin: 0 0 4px 0;
            font-size: 13px;
            line-height: 1.4;
            color: #bbb;
        }

        /* FLEX WRAP FOR INPUT + BUTTON */
        .ref-flex {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 15px;
        }

        /* INPUT */
        .ref-input {
            flex: 1;
            padding: 10px 12px;
            border-radius: 8px;
            background: #000;
            border: 1px solid #333;
            color: #fff;
            font-size: 14px;
        }

        /* BUTTON */
        .ref-copy-btn {
            background: #3bb8ff;
            border: none;
            color: #000;
            padding: 10px 18px;
            border-radius: 8px;
            font-weight: 600;
            transition: 0.25s ease-in-out;
            white-space: nowrap;
        }

        .ref-copy-btn:hover {
            background: #1fa6f3;
        }

        /* KPI STACK (left side) */
        .kpi-stack {
            display: flex;
            flex-direction: column;
            gap: 12px;
            height: 100%;
        }

        /* -------------------------------
                            MOBILE RESPONSIVE FIX
                     --------------------------------*/
        @media (max-width: 575px) {
            .ref-flex {
                flex-direction: column;
                align-items: stretch;
            }

            .ref-input {
                width: 100%;
            }

            .ref-copy-btn {
                width: 100%;
                text-align: center;
            }
        }

        /* ===============================
                               LEVEL FILTER – THEME FIX
                            ================================ */

        /* Parent wrapper safety */
        .level-filter-wrap {
            position: relative;
            z-index: 20;
        }

        /* Dark themed dropdown */
        #levelFilter {
            background-color: #0b0b0b;
            color: #fff;
            border: 1px solid #2a2a2a;
            border-radius: 8px;
            padding: 8px 38px 8px 12px;
            font-size: 14px;
            min-width: 150px;
            cursor: pointer;

            /* remove default bootstrap arrow */
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;

            /* custom arrow */
            background-image: url("data:image/svg+xml,%3Csvg fill='white' viewBox='0 0 16 16' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1.5 5.5l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 12px;
        }

        /* Hover + focus */
        #levelFilter:hover {
            border-color: #3bb8ff;
        }

        #levelFilter:focus {
            outline: none;
            box-shadow: 0 0 0 2px rgba(59, 184, 255, 0.25);
            border-color: #3bb8ff;
        }

        /* Ensure dropdown opens downward */
        #levelFilter option {
            background: #0b0b0b;
            color: #fff;
        }
    /* ===============================
                                                               TAB NAVIGATION
                                                            ================================ */
            .ref-tabs {
                display: flex;
                gap: 8px;
                margin-bottom: 20px;
                border-bottom: 2px solid #222;
            }

            .ref-tab-btn {
                background: transparent;
                border: none;
                color: #9bb3c7;
                padding: 12px 24px;
                font-size: 14px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
                border-bottom: 3px solid transparent;
                margin-bottom: -2px;
            }

            .ref-tab-btn:hover {
                color: #3bb8ff;
            }

            .ref-tab-btn.active {
                color: #3bb8ff;
                border-bottom-color: #3bb8ff;
            }

            .ref-tab-content {
                display: none;
            }

            .ref-tab-content.active {
                display: block;
            }

            /* ===============================
                                                               D3 ORG CHART STYLES
                                                            ================================ */
            :root {
                --primary-cyan: #3fb6f4;
                --success-green: #62BC40;
                --bg-dark: #121212;
                --bg-card: #1a1a1a;
                --border-color: #2a2a2a;
                --text-primary: #fff;
                --text-secondary: #9bb3c7;
            }

            .org-toolbar {
                display: flex;
                gap: 8px;
                flex-wrap: wrap;
                justify-content: flex-end;
                align-items: center;
                margin-bottom: 12px;
            }

            .org-toolbar .btn {
                background: #1a1a1a;
                color: var(--text-primary);
                border: 1px solid var(--border-color);
                padding: 8px 16px;
                border-radius: 8px;
                font-size: 13px;
                font-weight: 500;
                transition: all 0.3s ease;
            }

            .org-toolbar .btn:hover {
                background: var(--primary-cyan);
                border-color: var(--primary-cyan);
                color: #000;
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(63, 182, 244, 0.3);
            }

            .orgbox {
                height: 600px;
                border-radius: 12px;
                background: #1a1a1a;
                border: 1px solid var(--border-color);
                position: relative;
                overflow: hidden;
            }

            .org-node {
                width: 280px;
                height: 92px;
                background: linear-gradient(135deg, #1a1a1a 0%, #121212 100%);
                border: 1px solid #2a2a2a;
                border-radius: 12px;
                display: grid;
                grid-template-columns: 72px 1fr;
                gap: 10px;
                padding: 10px;
                color: var(--text-primary);
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
                transition: all 0.3s ease;
            }

            .org-node:hover {
                border-color: var(--primary-cyan);
                box-shadow: 0 6px 20px rgba(63, 182, 244, 0.2);
                transform: translateY(-2px);
            }

            .org-node.me {
                height: 110px;
                border-color: var(--primary-cyan);
                box-shadow: 0 8px 24px rgba(63, 182, 244, 0.4),
                    inset 0 1px 0 rgba(63, 182, 244, 0.1);
                background: linear-gradient(135deg, #1e3a4f 0%, #121212 100%);
            }

            .org-node .avatar {
                width: 62px;
                height: 62px;
                border-radius: 12px;
                display: grid;
                place-items: center;
                font-weight: 800;
                font-size: 20px;
                color: #fff;
                border: 3px solid rgba(255, 255, 255, .15);
                transition: all 0.3s ease;
            }

            .org-node:hover .avatar {
                border-color: var(--primary-cyan);
                box-shadow: 0 0 20px rgba(63, 182, 244, 0.4);
            }

            .org-node.me .avatar {
                width: 74px;
                height: 74px;
                border-radius: 14px;
                font-size: 24px;
                border-width: 4px;
                border-color: var(--primary-cyan);
            }

            .g-a {
                background: linear-gradient(135deg, #3fb6f4 0%, #2a90c9 100%);
            }

            .g-b {
                background: linear-gradient(135deg, #62BC40 0%, #4a9530 100%);
            }

            .g-c {
                background: linear-gradient(135deg, #be9cff 0%, #9370d8 100%);
            }

            .g-me {
                background: linear-gradient(135deg, #3fb6f4 0%, #1f8ed8 100%);
                box-shadow: 0 0 30px rgba(63, 182, 244, 0.6);
            }

            .org-node .info {
                display: flex;
                flex-direction: column;
                justify-content: center;
            }

            .org-node .nm {
                font-weight: 700;
                font-size: 15px;
                line-height: 1.15;
                margin: 0 0 4px;
                color: #fff;
            }

            .org-node .meta {
                font-size: 12px;
                color: var(--text-secondary);
            }

            .org-node .tag {
                display: inline-block;
                font-size: 11px;
                padding: 3px 10px;
                border-radius: 999px;
                background: rgba(63, 182, 244, .15);
                color: var(--primary-cyan);
                margin-top: 6px;
                border: 1px solid rgba(63, 182, 244, .3);
                font-weight: 600;
            }

            .org-node.me .tag {
                background: rgba(98, 188, 64, .15);
                color: var(--success-green);
                border-color: rgba(98, 188, 64, .3);
            }

            .status-pill {
                position: absolute;
                right: 12px;
                top: 12px;
                z-index: 5;
                font: 12px/1.2 system-ui;
                background: #1a1a1a;
                color: var(--primary-cyan);
                border: 1px solid var(--border-color);
                border-radius: 999px;
                padding: 6px 12px;
                font-weight: 600;
            }
        </style>

        <div class="col-lg-10 col-md-9 px-4 py-4">
            <h5 class="te-page-title mb-3">Referrals</h5>

            <!-- KPI + Referral Link (Left/Right Layout) -->
            <div class="row g-3 mb-3">

                <!-- LEFT: KPI STACK - NOW DYNAMIC -->
                <div class="col-12 col-lg-4">
                    <div class="kpi-stack">
                        <div class="stat-card">
                            <small id="statLabel">All Levels Referrals</small>
                            <h5 class="mb-0" id="statCount">{{ $allReferrals ?? '0' }}</h5>
                        </div>

                        <div class="stat-card">
                            <small id="investLabel">All Levels Investment</small>
                            <h5 class="mb-0" id="statInvestment">${{ number_format($allInvestment ?? 0, 2) }}</h5>
                        </div>
                    </div>
                </div>

                <!-- RIGHT: REFERRAL LINK -->
                <div class="col-12 col-lg-8">
                    <div class="ref-card">
                        <div class="ref-card-head mb-3">Your Referral Link</div>

                        <div class="ref-card-desc">
                            <p>Refer 10 friends to Task &amp; Earn and get rewarded with $1! Share the opportunity with your
                                network and start earning today!</p>
                            <p>Referral reward of $1 for every 10 successful referrals.</p>
                            <p>Referrals must sign up and complete tasks to qualify.</p>
                            <p>Reward will be credited to your account within 24 hours.</p>
                        </div>

                        <div class="ref-flex">
                            <input type="text" class="ref-input" id="refLink"
                                value="{{ route('register', ['ref' => auth()->user()->username]) }}" readonly
                                autocomplete="off">

                            <button type="button" class="ref-copy-btn" id="copyRefBtn">
                                <i class="bi bi-clipboard-check me-2"></i> Copy
                            </button>
                        </div>
                    </div>
                </div>

            </div>

            {{-- TAB NAVIGATION --}}
            <div class="ref-tabs">
                <button class="ref-tab-btn active" data-tab="table-view">
                    <i class="bi bi-table me-2"></i>Table View
                </button>
                <button class="ref-tab-btn" data-tab="chart-view">
                    <i class="bi bi-diagram-3 me-2"></i>Chart View
                </button>
            </div>

            {{-- TABLE VIEW TAB --}}
            <div class="ref-tab-content active" id="table-view">
                <div class="d-flex justify-content-end mb-3 level-filter-wrap">
                    <select id="levelFilter">
                        <option value="">All Levels</option>
                        @for ($i = 1; $i <= 10; $i++)
                            <option value="{{ $i }}">Level {{ $i }}</option>
                        @endfor
                    </select>
                </div>

                {{-- Referrals Table --}}
                <div class="te-panel">
                    <div class="te-table-wrap">
                        <div class="table-responsive">
                            <table class="table te-table referrals align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Username</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Level</th>
                                        <th>Current Card</th>
                                        <th>Today Earning</th>
                                        <th>KYC Status</th>
                                        <th>Total Investment</th>
                                        @if ($referralsAdminView)
                                            <th>Invest type (by amount)</th>
                                        @endif
                                        <th>Total Cards</th>
                                        <th>Total Card Amount</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- CHART VIEW TAB --}}
            <div class="ref-tab-content" id="chart-view">
                <div class="te-panel p-4">
                    {{-- Chart Toolbar --}}
                    <div class="org-toolbar mb-3">
                        <button class="btn" id="fit-chart"><i class="bi bi-arrows-angle-contract me-1"></i>Fit</button>
                        <button class="btn" id="zin-chart"><i class="bi bi-zoom-in me-1"></i>Zoom In</button>
                        <button class="btn" id="zout-chart"><i class="bi bi-zoom-out me-1"></i>Zoom Out</button>
                        <button class="btn" id="exp-chart"><i class="bi bi-arrows-expand me-1"></i>Expand All</button>
                        <button class="btn" id="col-chart"><i class="bi bi-arrows-collapse me-1"></i>Collapse All</button>
                    </div>

                    {{-- Chart Container --}}
                    <div id="referral-chart" class="orgbox">
                        <span class="status-pill">Loading chart...</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- COPY SCRIPT -->
        <script>
            (function () {
                const btn = document.getElementById('copyRefBtn');
                const input = document.getElementById('refLink');
                if (!btn || !input) return;

                btn.addEventListener('click', async () => {
                    await navigator.clipboard.writeText(input.value);
                    btn.innerHTML = '<i class="bi bi-check2-circle me-2"></i>Copied!';
                    setTimeout(() => btn.innerHTML = '<i class="bi bi-clipboard-check me-2"></i> Copy', 1500);
                });
            })();
        </script>

        <!-- DATATABLE -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

        <script>
            $.fn.dataTable.ext.errMode = 'throw';

            window.REFERRALS_ADMIN_VIEW = @json($referralsAdminView);
            window.REFERRALS_DATE_COL = {{ (int) $referralsDateColIndex }};

            $(document).ready(function () {

                console.log("✅ Referrals DataTable initializing...");

                const baseColumns = [{
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'username'
                    },
                    {
                        data: 'email'
                    },
                    {
                        data: 'phoneno'
                    },
                    {
                        data: 'level'
                    },
                    {
                        data: 'userplan'
                    },
                    {
                        data: 'todayEarning'
                    },
                    {
                        data: 'userkyc'
                    },
                    {
                        data: 'totalInvestment'
                    },
                ];
                if (window.REFERRALS_ADMIN_VIEW) {
                    baseColumns.push({
                        data: 'investmentTypeBreakdown',
                        orderable: false,
                        searchable: true
                    });
                }
                baseColumns.push(
                    { data: 'totalCardsBought' },
                    { data: 'totalCardAmount' },
                    { data: 'created_at' }
                );

                // ✅ INIT DATATABLE & STORE IN VARIABLE
                let referralTable = $('.referrals').DataTable({
                    processing: true,
                    serverSide: true,

                    ajax: {
                        url: "{{ route('user.referrals.ajax') }}",
                        type: "GET",

                        // ✅ SEND LEVEL FILTER TO BACKEND
                        data: function (d) {
                            d.level = $('#levelFilter').val();
                        },

                        dataSrc: function (json) {
                            console.log("✅ AJAX RESPONSE:", json);
                            return json.data || [];
                        },

                        error: function (xhr) {
                            console.error("❌ AJAX ERROR:", xhr.responseText);
                        }
                    },

                    columns: baseColumns,

                    order: [
                        [window.REFERRALS_DATE_COL, 'desc']
                    ]
                });

                // ✅ FUNCTION TO UPDATE STATS
                function updateStats(level) {
                    console.log("📊 updateStats called with level:", level);

                    const statsUrl = "{{ route('user.referrals.stats') }}";

                    $.ajax({
                        url: statsUrl,
                        type: 'GET',
                        data: {
                            level: level
                        },
                        beforeSend: function () {
                            console.log("🔄 Fetching stats for level:", level);
                        },
                        success: function (response) {
                            console.log("✅ Stats Response:", response);

                            // Update labels
                            if (level) {
                                $('#statLabel').text('Level ' + level + ' Referrals');
                                $('#investLabel').text('Level ' + level + ' Investment');
                            } else {
                                $('#statLabel').text('All Levels Referrals');
                                $('#investLabel').text('All Levels Investment');
                            }

                            // Update values
                            $('#statCount').text(response.totalReferrals);
                            $('#statInvestment').text('$' + response.totalInvestment);

                            console.log("✅ Stats updated successfully!");
                        },
                        error: function (xhr) {
                            console.error("❌ Stats AJAX ERROR:", xhr.status, xhr.responseText);
                        }
                    });
                }

                // ✅ LEVEL FILTER CHANGE EVENT
                $('#levelFilter').on('change', function () {
                    const selectedLevel = $(this).val();
                    console.log("🔁 Level filter changed to:", selectedLevel || "All Levels");

                    // Reload table
                    referralTable.ajax.reload();

                    // Update stats
                    updateStats(selectedLevel);
                });

                // ✅ Load initial stats based on dropdown value
                console.log("🚀 Page loaded. Loading initial stats...");
                const initialLevel = $('#levelFilter').val();
                console.log("📍 Initial level from dropdown:", initialLevel || "All Levels");
                updateStats(initialLevel);

            });
        </script>

        {{-- TAB SWITCHING SCRIPT --}}
        <script>
            // Placeholder for chart initialization
            window.chartInitialized = false;
            window.chartReadyCallbacks = [];

            // Function to call when chart library is ready
            window.initializeChart = function () {
                console.log('Chart initialization requested, waiting for D3 library...');
                const chartBox = document.getElementById('referral-chart');
                if (chartBox) {
                    chartBox.querySelector('.status-pill').textContent = 'Loading libraries...';
                }
            };

            document.addEventListener('DOMContentLoaded', function () {
                const tabButtons = document.querySelectorAll('.ref-tab-btn');
                const tabContents = document.querySelectorAll('.ref-tab-content');

                tabButtons.forEach(button => {
                    button.addEventListener('click', function () {
                        const targetTab = this.getAttribute('data-tab');

                        // Remove active class from all buttons and contents
                        tabButtons.forEach(btn => btn.classList.remove('active'));
                        tabContents.forEach(content => content.classList.remove('active'));

                        // Add active class to clicked button and corresponding content
                        this.classList.add('active');
                        document.getElementById(targetTab).classList.add('active');

                        // If switching to chart view, initialize chart if not already done
                        if (targetTab === 'chart-view' && !window.chartInitialized && window.initializeChart) {
                            window.initializeChart();
                        }
                    });
                });
            });
        </script>

        {{-- D3.JS CHART SCRIPT --}}
        <script type="module">
            (async () => {
                const D3 = ['https://esm.sh/d3@7', 'https://unpkg.com/d3@7?module'];
                const ORG = ['https://esm.sh/d3-org-chart@3', 'https://unpkg.com/d3-org-chart@3.2.0?module'];

                async function tryImport(list) {
                    let e;
                    for (const u of list) {
                        try {
                            return await import(u);
                        } catch (err) {
                            e = err;
                        }
                    }
                    throw e;
                }

                const chartBox = document.getElementById('referral-chart');
                if (!chartBox) return;

                let OrgModule, chart;
                try {
                    await tryImport(D3);
                    OrgModule = await tryImport(ORG);
                } catch {
                    chartBox.innerHTML =
                        '<div style="height:100%;display:grid;place-items:center;color:#ffb3b3">CDN blocked or unavailable</div>';
                    return;
                }

                const Chart = OrgModule.OrgChart || OrgModule.default;
                if (!Chart) {
                    chartBox.innerHTML =
                        '<div style="height:100%;display:grid;place-items:center;color:#ffb3b3">OrgChart library missing</div>';
                    return;
                }

                window.initializeChart = async function () {
                    // Prevent multiple initializations
                    if (window.chartInitialized) {
                        console.log('Chart already initialized');
                        return;
                    }

                    try {
                        console.log('🎨 Initializing D3 chart...');
                        const statusPill = chartBox.querySelector('.status-pill');
                        if (statusPill) statusPill.textContent = 'Loading data...';

                        // Fetch referral data from AJAX endpoint
                        const response = await fetch("{{ route('user.referrals.ajax') }}", {
                            method: 'GET',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            }
                        });

                        if (!response.ok) {
                            throw new Error('Failed to fetch referral data');
                        }

                        const json = await response.json();
                        const rawData = json.data || [];

                        if (!rawData.length) {
                            chartBox.innerHTML =
                                '<div style="height:100%;display:grid;place-items:center;color:#9bb3c7">No referral data available</div>';
                            return;
                        }


                        // Transform data for D3 org chart
                        // Add current user as root
                        const currentUserId = {{ auth()->id() }};
                        const chartData = [{
                            id: currentUserId,
                            parentId: null,
                            name: "{{ auth()->user()->name ?? 'You' }}",
                            code: "{{ auth()->user()->username ?? '-' }}",
                            type: 'me',
                            g: 'g-me',
                            level: 0
                        }];


                        // Add referrals as children with proper parent relationships
                        const palette = ['g-a', 'g-b', 'g-c'];
                        rawData.forEach((ref, index) => {
                            // Use level_num which has the raw numeric value, fallback to level field
                            const levelNum = parseInt(ref.level_num) || parseInt(ref.level) || 1;

                            // Use the parent_id from the backend, defaulting to current user if not set
                            const parentId = ref.parent_id || currentUserId;

                            // Debug logging
                            console.log(`User ${ref.username}: Level ${levelNum}, Parent ID: ${parentId}, Raw:`, ref);

                            chartData.push({
                                id: ref.id || `ref-${index}`,
                                parentId: parentId,
                                name: ref.username || ref.name || 'Unknown',
                                code: ref.username || '-',
                                joined: ref.created_at || '-',
                                type: `l${levelNum}`,
                                g: palette[index % palette.length],
                                level: levelNum,
                                investment: ref.totalInvestment || '0',
                                kyc: ref.userkyc || 'Pending'
                            });
                        });

                        console.log('📊 Final chart data:', chartData);


                        const esc = s => (s ?? '').replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g,
                            "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
                        const initials = name => {
                            const p = (name || '').trim().split(/\s+/);
                            return (((p[0] || '?')[0] || '?') + (p.length > 1 ? (p[p.length - 1][0] ||
                                '') : '')).toUpperCase();
                        };

                        const nodeHTML = d => {
                            const n = d.data || d,
                                g = n.g || 'g-a',
                                me = n.type === 'me';

                            // Get the actual level number from the data
                            const levelNum = me ? 0 : (parseInt(n.level) || 1);
                            const levelText = me ? 'YOU' : `Level ${levelNum}`;

                            return `<div class="org-node ${me ? 'me' : ''}">
                                                <div class="avatar ${me ? 'g-me' : g}">${initials(n.name)}</div>
                                                <div class="info">
                                                    <div class="nm">${esc(n.name)}</div>
                                                    <div class="meta">Code: ${esc(n.code || '-')}</div>
                                                    ${n.joined ? `<div class="meta">Joined: ${esc(n.joined)}</div>` : ''}
                                                    <span class="tag">${levelText}</span>
                                                </div>
                                            </div>`;
                        };



                        // Initialize chart
                        chart = new Chart()
                            .container('#referral-chart')
                            .nodeId(d => d.id)
                            .parentNodeId(d => d.parentId)
                            .nodeWidth(() => 280)
                            .nodeHeight(d => d?.data?.type === 'me' ? 110 : 92)
                            .childrenMargin(() => 40)
                            .compact(false)
                            .nodeContent(nodeHTML)
                            .data(chartData)
                            .render()
                            .fit();

                        // Force collapse all then expand root
                        chart.collapseAll();
                        chart.expand(d => d.result.id === currentUserId);
                        chart.fit(); // Re-fit after collapsing

                        // Update status pill
                        const pill = chartBox.querySelector('.status-pill');
                        if (pill) pill.textContent = `Total Users: ${chartData.length}`;

                        // Wire up toolbar buttons
                        document.getElementById('fit-chart')?.addEventListener('click', () => chart.fit());

                        // Zoom In
                        document.getElementById('zin-chart')?.addEventListener('click', () => {
                            chart.zoomIn(); 
                        });

                        // Zoom Out
                        document.getElementById('zout-chart')?.addEventListener('click', () => {
                            chart.zoomOut();
                        });

                        document.getElementById('exp-chart')?.addEventListener('click', () => chart.expandAll());
                        document.getElementById('col-chart')?.addEventListener('click', () => chart.collapseAll());

                        window.chartInitialized = true;
                        console.log('✅ Chart initialized successfully');

                    } catch (error) {
                        console.error('Chart initialization error:', error);
                        chartBox.innerHTML =
                            `<div style="height:100%;display:grid;place-items:center;color:#ffb3b3">Error loading chart: ${error.message}</div>`;
                    }
                };

                console.log('✅ D3 libraries loaded successfully');

                // Check if chart view is already active (user clicked before library loaded)
                const chartView = document.getElementById('chart-view');
                if (chartView && chartView.classList.contains('active') && !window.chartInitialized) {
                    console.log('Chart view is active, auto-initializing...');
                    window.initializeChart();
                }

            })();
        </script>
@endsection