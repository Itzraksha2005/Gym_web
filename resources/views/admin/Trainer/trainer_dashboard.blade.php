<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Trainer Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      background: #0a0a0a;
      color: #f0ede6;
      font-family: 'DM Sans', sans-serif;
      min-height: 100vh;
    }

    /* ── SIDEBAR ── */
    .db-sidebar {
      position: fixed;
      left: 0; top: 0; bottom: 0;
      width: 220px;
      background: #111;
      border-right: 0.5px solid #222;
      padding: 28px 0 20px;
      display: flex;
      flex-direction: column;
      z-index: 100;
    }

    .db-logo {
      font-family: 'Bebas Neue', sans-serif;
      font-size: 26px;
      letter-spacing: 2px;
      color: #e8441f;
      padding: 0 24px 28px;
      border-bottom: 0.5px solid #222;
    }
    .db-logo span { color: #f0ede6; }

    .db-nav { padding: 20px 0; flex: 1; }

    .db-nav-item {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 11px 24px;
      font-size: 13.5px;
      font-weight: 500;
      color: #888;
      cursor: pointer;
      text-decoration: none;
      border-left: 2px solid transparent;
      transition: all 0.15s;
    }
    .db-nav-item:hover { color: #f0ede6; background: #1a1a1a; }
    .db-nav-item.active { color: #e8441f; border-left-color: #e8441f; background: #1a1a1a; }
    .db-nav-icon { font-size: 16px; width: 20px; text-align: center; }

    .db-sidebar-footer {
      padding: 20px 24px 0;
      border-top: 0.5px solid #222;
    }

    .db-logout {
      width: 100%;
      padding: 10px;
      background: transparent;
      border: 0.5px solid #333;
      border-radius: 8px;
      color: #888;
      font-family: 'DM Sans', sans-serif;
      font-size: 13px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      text-decoration: none;
      transition: all 0.15s;
    }
    .db-logout:hover { border-color: #e8441f; color: #e8441f; }

    /* ── MAIN ── */
    .db-main {
      margin-left: 220px;
      padding: 32px 36px;
      min-height: 100vh;
    }

    /* ── TOPBAR ── */
    .db-topbar {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 36px;
    }

    .db-greeting {
      font-family: 'Bebas Neue', sans-serif;
      font-size: 34px;
      letter-spacing: 1.5px;
      line-height: 1.1;
    }
    .db-greeting span { color: #e8441f; }
    .db-date { font-size: 12.5px; color: #666; margin-top: 4px; }

    .db-profile-pill {
      display: flex;
      align-items: center;
      gap: 12px;
      background: #161616;
      border: 0.5px solid #2a2a2a;
      border-radius: 40px;
      padding: 8px 16px 8px 8px;
    }
    .db-avatar {
      width: 36px; height: 36px;
      border-radius: 50%;
      background: linear-gradient(135deg, #e8441f, #ff7846);
      display: flex; align-items: center; justify-content: center;
      font-weight: 600; font-size: 13px; color: #fff;
    }
    .db-pill-name { font-size: 13.5px; font-weight: 500; }
    .db-pill-role { font-size: 11.5px; color: #666; }

    /* ── STATS ── */
    .db-stats {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 16px;
      margin-bottom: 28px;
    }

    .db-stat {
      background: #161616;
      border: 0.5px solid #222;
      border-radius: 14px;
      padding: 22px 24px;
      position: relative;
      overflow: hidden;
      transition: border-color 0.2s;
    }
    .db-stat:hover { border-color: rgba(232,68,31,0.3); }

    .db-stat-accent {
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 2px;
    }
    .accent-total    { background: #e8441f; }
    .accent-active   { background: #22c55e; }
    .accent-inactive { background: #555; }

    .db-stat-num {
      font-family: 'Bebas Neue', sans-serif;
      font-size: 48px;
      letter-spacing: 1px;
      line-height: 1;
      margin-bottom: 4px;
    }
    .num-total    { color: #e8441f; }
    .num-active   { color: #22c55e; }
    .num-inactive { color: #888; }

    .db-stat-label {
      font-size: 11.5px;
      color: #666;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .db-stat-watermark {
      position: absolute;
      right: 18px; bottom: 10px;
      font-size: 52px;
      opacity: 0.05;
      line-height: 1;
    }

    /* ── BODY GRID ── */
    .db-body-grid {
      display: grid;
      grid-template-columns: 1fr 320px;
      gap: 20px;
    }

    .db-section-title {
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: 1.5px;
      color: #555;
      margin-bottom: 14px;
    }

    /* ── MEMBERS ── */
    .db-members-list { display: flex; flex-direction: column; gap: 8px; }

    .db-member {
      background: #161616;
      border: 0.5px solid #222;
      border-radius: 12px;
      padding: 14px 18px;
      display: flex;
      align-items: center;
      gap: 14px;
      transition: all 0.15s;
      cursor: pointer;
    }
    .db-member:hover { border-color: #333; background: #1c1c1c; transform: translateX(3px); }

    .db-member-av {
      width: 40px; height: 40px;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-weight: 600; font-size: 13px;
      flex-shrink: 0;
    }

    .db-member-name { font-size: 14px; font-weight: 500; }
    .db-member-plan { font-size: 12px; color: #666; margin-top: 2px; }

    .db-member-meta {
      display: flex;
      flex-direction: column;
      align-items: flex-end;
      gap: 5px;
      margin-left: auto;
    }

    .db-badge {
      font-size: 11px;
      font-weight: 500;
      padding: 3px 10px;
      border-radius: 20px;
      letter-spacing: 0.3px;
    }
    .badge-active   { background: #0f2a1a; color: #22c55e; border: 0.5px solid rgba(34,197,94,0.3); }
    .badge-inactive { background: #1f1f1f; color: #666;    border: 0.5px solid rgba(100,100,100,0.3); }
    .badge-pending  { background: #2a1f0a; color: #f59e0b; border: 0.5px solid rgba(245,158,11,0.3); }

    /* ── RIGHT COLUMN ── */
    .db-card {
      background: #161616;
      border: 0.5px solid #222;
      border-radius: 14px;
      padding: 24px;
      margin-bottom: 20px;
    }

    .db-profile-header {
      display: flex;
      align-items: center;
      gap: 16px;
      margin-bottom: 20px;
    }
    .db-profile-av {
      width: 54px; height: 54px;
      border-radius: 50%;
      background: linear-gradient(135deg, #e8441f, #ff7846);
      display: flex; align-items: center; justify-content: center;
      font-family: 'Bebas Neue', sans-serif;
      font-size: 20px; color: #fff;
      flex-shrink: 0;
    }
    .db-profile-name { font-size: 16px; font-weight: 600; }
    .db-profile-spec { font-size: 12.5px; color: #e8441f; margin-top: 2px; }

    .db-profile-rows {
      border-top: 0.5px solid #222;
      padding-top: 16px;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }
    .db-profile-row { display: flex; justify-content: space-between; align-items: center; }
    .db-row-label { font-size: 11px; color: #555; text-transform: uppercase; letter-spacing: 1px; }
    .db-row-val   { font-size: 13px; color: #ccc; }

    .db-progress-bar {
      height: 3px;
      background: #222;
      border-radius: 2px;
      margin-top: 18px;
      overflow: hidden;
    }
    .db-progress-fill {
      height: 100%;
      background: linear-gradient(90deg, #e8441f, #ff7846);
      border-radius: 2px;
      width: 72%;
    }
    .db-progress-label {
      display: flex;
      justify-content: space-between;
      font-size: 11px;
      color: #555;
      margin-top: 5px;
    }

    /* ── SCHEDULE ── */
    .db-schedule-list { display: flex; flex-direction: column; gap: 8px; }

    .db-schedule-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 10px 12px;
      background: #111;
      border: 0.5px solid #1e1e1e;
      border-radius: 8px;
    }
    .db-schedule-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
    .db-schedule-time { font-size: 11.5px; color: #555; width: 46px; }
    .db-schedule-name { font-size: 13px; font-weight: 500; }
    .db-schedule-type { font-size: 11px; color: #666; margin-top: 1px; }

    /* ── RESPONSIVE ── */
    @media (max-width: 900px) {
      .db-sidebar { display: none; }
      .db-main { margin-left: 0; padding: 20px 16px; }
      .db-body-grid { grid-template-columns: 1fr; }
      .db-stats { grid-template-columns: 1fr 1fr; }
    }
  </style>
</head>
<body>

<!-- ════════════════════════════════ SIDEBAR ════════════════════════════════ -->
<aside class="db-sidebar">
  <div class="db-logo">GYM<span>FIT</span></div>
  

  <nav class="db-nav">
    <a href="#" class="db-nav-item active">
      <span class="db-nav-icon">⊞</span> Dashboard
    </a>
    <a href="#" class="db-nav-item">
      <span class="db-nav-icon">◎</span> Members
    </a>
    <a href="#" class="db-nav-item">
      <span class="db-nav-icon">◷</span> Schedule
    </a>
    <a href="#" class="db-nav-item">
      <span class="db-nav-icon">↗</span> Progress
    </a>
    <a href="#" class="db-nav-item">
      <span class="db-nav-icon">◈</span> Workouts
    </a>
    <a href="#" class="db-nav-item">
      <span class="db-nav-icon">⊙</span> Settings
    </a>
  </nav>

  <div class="db-sidebar-footer">
    <a href="{{ url('admin/logout') }}" class="db-logout">↩ &nbsp;Logout</a>
  </div>
</aside>

<!-- ════════════════════════════════ MAIN ════════════════════════════════ -->
<main class="db-main">

  <!-- TOPBAR -->
  <div class="db-topbar">
    <div>
      <div class="db-greeting">
        Good Morning,<br>
        <span>{{ $trainer->name ?? 'Trainer' }}</span>
      </div>
      <div class="db-date" id="liveDate"></div>
    </div>

    <div class="db-profile-pill">
      <div class="db-avatar" id="topAvatar"></div>
      <div>
        <div class="db-pill-name">{{ $trainer->name ?? 'Trainer' }}</div>
        <div class="db-pill-role">{{ $trainer->specialization ?? 'Trainer' }}</div>
      </div>
    </div>
  </div>

  <!-- STATS -->
  @php
    $totalMembers    = count($members);
    $activeMembers   = collect($members)->where('status','active')->count();
    $inactiveMembers = $totalMembers - $activeMembers;
  @endphp

  <div class="db-stats">
    <div class="db-stat">
      <div class="db-stat-accent accent-total"></div>
      <div class="db-stat-num num-total">{{ $totalMembers }}</div>
      <div class="db-stat-label">Total Members</div>
      <div class="db-stat-watermark">◎</div>
    </div>
    <div class="db-stat">
      <div class="db-stat-accent accent-active"></div>
      <div class="db-stat-num num-active">{{ $activeMembers }}</div>
      <div class="db-stat-label">Active Members</div>
      <div class="db-stat-watermark">↑</div>
    </div>
    <div class="db-stat">
      <div class="db-stat-accent accent-inactive"></div>
      <div class="db-stat-num num-inactive">{{ $inactiveMembers }}</div>
      <div class="db-stat-label">Inactive Members</div>
      <div class="db-stat-watermark">◷</div>
    </div>
  </div>

  <!-- BODY GRID -->
  <div class="db-body-grid">

    <!-- LEFT: MEMBER LIST -->
    <div>
      <div class="db-section-title">Assigned Members</div>
      <div class="db-members-list">
        @foreach ($members as $member)
        @php
          $initials = collect(explode(' ', $member->name))->map(fn($w) => strtoupper($w[0]))->implode('');
          $colors   = ['#e8441f','#22c55e','#3b82f6','#f59e0b','#a855f7','#06b6d4','#ec4899'];
          $color    = $colors[$loop->index % count($colors)];
          $badgeClass = match(strtolower($member->status)) {
            'active'   => 'badge-active',
            'inactive' => 'badge-inactive',
            default    => 'badge-pending',
          };
        @endphp
        <div class="db-member">
          <div class="db-member-av"
               style="background:{{ $color }}22; color:{{ $color }};">
            {{ $initials }}
          </div>
          <div>
            <div class="db-member-name">{{ $member->name }}</div>
            <div class="db-member-plan">{{ $member->plan ?? 'No plan assigned' }}</div>
          </div>
          <div class="db-member-meta">
            <span class="db-badge {{ $badgeClass }}">
              {{ ucfirst($member->status) }}
            </span>
          </div>
        </div>
        @endforeach
      </div>
    </div>

    <!-- RIGHT COLUMN -->
    <div>

      <!-- TRAINER PROFILE CARD -->
      <div class="db-card">
        <div class="db-profile-header">
          <div class="db-profile-av" id="profileAvatar"></div>
          <div>
            <div class="db-profile-name">{{ $trainer->name ?? 'No Name' }}</div>
            <div class="db-profile-spec">{{ $trainer->specialization ?? 'No Specialization' }}</div>
          </div>
        </div>
        <div class="db-profile-rows">
          <div class="db-profile-row">
            <span class="db-row-label">Email</span>
            <span class="db-row-val">{{ $trainer->email ?? '—' }}</span>
          </div>
          <div class="db-profile-row">
            <span class="db-row-label">Phone</span>
            <span class="db-row-val">{{ $trainer->phone ?? '—' }}</span>
          </div>
          <div class="db-profile-row">
            <span class="db-row-label">Members</span>
            <span class="db-row-val">{{ $totalMembers }} assigned</span>
          </div>
        </div>
        <div class="db-progress-bar">
          <div class="db-progress-fill"
               style="width:{{ round(($activeMembers / max($totalMembers,1)) * 100) }}%">
          </div>
        </div>
        <div class="db-progress-label">
          <span>Active rate</span>
          <span>{{ round(($activeMembers / max($totalMembers,1)) * 100) }}%</span>
        </div>
      </div>

      <!-- TODAY'S SCHEDULE -->
      <div class="db-card">
        <div class="db-section-title">Today's Schedule</div>
        <div class="db-schedule-list">
          <div class="db-schedule-item">
            <div class="db-schedule-dot" style="background:#22c55e;"></div>
            <div class="db-schedule-time">07:00</div>
            <div>
              <div class="db-schedule-name">Morning HIIT</div>
              <div class="db-schedule-type">Group Session</div>
            </div>
          </div>
          <div class="db-schedule-item">
            <div class="db-schedule-dot" style="background:#e8441f;"></div>
            <div class="db-schedule-time">09:30</div>
            <div>
              <div class="db-schedule-name">Strength Training</div>
              <div class="db-schedule-type">1-on-1</div>
            </div>
          </div>
          <div class="db-schedule-item">
            <div class="db-schedule-dot" style="background:#3b82f6;"></div>
            <div class="db-schedule-time">12:00</div>
            <div>
              <div class="db-schedule-name">Mobility & Core</div>
              <div class="db-schedule-type">Group Session</div>
            </div>
          </div>
          <div class="db-schedule-item">
            <div class="db-schedule-dot" style="background:#555;"></div>
            <div class="db-schedule-time">15:00</div>
            <div>
              <div class="db-schedule-name">Cardio Blast</div>
              <div class="db-schedule-type">1-on-1</div>
            </div>
          </div>
        </div>
      </div>

    </div><!-- /right col -->
  </div><!-- /body grid -->
</main>

<script>
  // Live date
  const d = new Date();
  const days   = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
  const months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
  document.getElementById('liveDate').textContent =
    days[d.getDay()] + ', ' + d.getDate() + ' ' + months[d.getMonth()] + ' ' + d.getFullYear();

  // Initials avatars
  function initials(name) {
    return (name || '??').split(' ').map(w => w[0]).join('').toUpperCase().slice(0,2);
  }
  const trainerName = "{{ $trainer->name ?? 'Trainer' }}";
  document.getElementById('topAvatar').textContent     = initials(trainerName);
  document.getElementById('profileAvatar').textContent = initials(trainerName);

  // Active nav item
  document.querySelectorAll('.db-nav-item').forEach(item => {
    item.addEventListener('click', function(e) {
      document.querySelectorAll('.db-nav-item').forEach(i => i.classList.remove('active'));
      this.classList.add('active');
    });
  });
</script>

</body>
</html>