@extends('admin.layouts.app')
@section('title','Settings')
@section('breadcrumb','Settings')
@section('content')
<div class="pgbody">
<style>
  .settings-grid-2 { padding:1.25rem; display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:1rem; }
  .settings-grid-3 { padding:1.25rem; display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:1rem; }
  .settings-grid-2 > div, .settings-grid-3 > div { min-width:0; }
  .settings-toggle-row { display:flex; align-items:center; justify-content:space-between; gap:.75rem; padding:1rem 1.25rem; border-bottom:1px solid #F8FAFC; }
  @media(max-width:768px){
    .settings-grid-2, .settings-grid-3 { grid-template-columns:minmax(0,1fr); padding:1rem; }
    .settings-toggle-row { padding:.875rem 1rem; }
  }
</style>

  <div style="margin-bottom:1.5rem;">
    <h1 class="pgtitle">System Settings</h1>
    <p class="pgsub">Manage system configuration, office information, booking rules, and preferences.</p>
  </div>

  <!-- Tabs -->
  <div class="tbbar" style="margin-bottom:1.25rem;width:fit-content;max-width:100%;overflow-x:auto;flex-wrap:nowrap;-webkit-overflow-scrolling:touch;">
    @foreach(['general'=>'General','office'=>'Office Info','notifications'=>'Notifications','booking'=>'Booking Rules','security'=>'Security'] as $k=>$lbl)
    <button class="tbbtn {{ $activeTab===$k?'active':'' }}" data-tabgroup="settings" data-tabid="{{ $k }}" onclick="switchTab('settings','{{ $k }}')" style="white-space:nowrap;flex-shrink:0;">{{ $lbl }}</button>
    @endforeach
  </div>

  <form method="POST" action="{{ route('admin.settings.update') }}">
    @csrf

    <!-- GENERAL -->
    <div data-tabpanel="settings" data-tabid="general" {{ $activeTab!=='general'?'class=hidden':'' }}>
      <div class="card" style="margin-bottom:1rem;">
        <div class="ch"><div class="ct">General Settings</div><div class="cs">Basic system configuration.</div></div>
        <div class="settings-grid-2">
          <div>
            <label class="fl">System Name</label>
            <input name="system_name" class="fi" value="{{ $settings['system_name'] }}"/>
          </div>
          <div>
            <label class="fl">System Version</label>
            <input class="fi" value="{{ $settings['version'] }}" readonly style="background:#F9FAFB;cursor:not-allowed;"/>
          </div>
          <div>
            <label class="fl">Timezone</label>
            <select name="timezone" class="fi">
              <option {{ $settings['timezone']==='Asia/Manila'?'selected':'' }}>Asia/Manila (UTC+8)</option>
              <option>UTC</option>
            </select>
          </div>
          <div>
            <label class="fl">Date Format</label>
            <select name="date_format" class="fi">
              <option>MMM DD, YYYY</option><option>YYYY-MM-DD</option><option>DD/MM/YYYY</option>
            </select>
          </div>
          <div style="grid-column:1/-1;">
            <label class="fl">System Description</label>
            <textarea name="description" class="fi" rows="3">{{ $settings['description'] }}</textarea>
          </div>
        </div>
        <!-- Toggles -->
        <div style="border-top:1px solid #F1F5F9;">
          @foreach([
            ['online_requests','Online Request Submission','Allow organizers to submit requests online.',($settings['online_requests'] ?? '1') === '1'],
            ['public_schedule','Public Schedule Visibility','Make the gymnasium schedule visible to public.',($settings['public_schedule'] ?? '1') === '1'],
            ['maintenance','Maintenance Mode','Disable public access while under maintenance.',($settings['maintenance'] ?? '0') === '1'],
          ] as $t)
          <div class="settings-toggle-row">
            <div>
              <div style="font-size:.8125rem;font-weight:600;color:#1E293B;">{{ $t[1] }}</div>
              <div style="font-size:.73rem;color:#94A3B8;margin-top:.15rem;">{{ $t[2] }}</div>
            </div>
            <button type="button" class="tsw {{ $t[3]?'on':'off' }}" onclick="toggleSwitch(this);this.nextElementSibling.value=this.classList.contains('on')?'1':'0'">
              <div class="tdot"></div>
            </button>
            <input type="hidden" name="{{ $t[0] }}" value="{{ $t[3]?'1':'0' }}"/>
          </div>
          @endforeach
        </div>
      </div>
    </div>

    <!-- OFFICE INFO -->
    <div data-tabpanel="settings" data-tabid="office" {{ $activeTab!=='office'?'class=hidden':'' }}>
      <div class="card" style="margin-bottom:1rem;">
        <div class="ch"><div class="ct">Office Information</div><div class="cs">Details about the managing office and facility.</div></div>
        <div class="settings-grid-2">
          @foreach([
            ['facility_name','Facility Name',$settings['facility_name'],'text'],
            ['office_name','Managing Office',$settings['office_name'],'text'],
            ['office_address','Office Address',$settings['office_address'],'text'],
            ['office_phone','Contact Number',$settings['office_phone'],'text'],
            ['office_email','Official Email',$settings['office_email'],'email'],
            ['office_hours','Office Hours',$settings['office_hours'],'text'],
          ] as $f)
          <div>
            <label class="fl">{{ $f[1] }}</label>
            <input name="{{ $f[0] }}" type="{{ $f[3] }}" class="fi" value="{{ $f[2] }}"/>
          </div>
          @endforeach
        </div>
      </div>
    </div>

    <!-- NOTIFICATIONS -->
    <div data-tabpanel="settings" data-tabid="notifications" {{ $activeTab!=='notifications'?'class=hidden':'' }}>
      <div class="card" style="margin-bottom:1rem;">
        <div class="ch"><div class="ct">Notification Settings</div><div class="cs">Configure automated email notifications.</div></div>
        <div class="settings-grid-2" style="margin-bottom:.5rem;">
          <div>
            <label class="fl">Notification Email</label>
            <input name="notif_email" type="email" class="fi" value="{{ $settings['notif_email'] }}"/>
          </div>
          <div>
            <label class="fl">Sender Name</label>
            <input name="sender_name" class="fi" value="{{ $settings['sender_name'] }}"/>
          </div>
        </div>
        <div style="border-top:1px solid #F1F5F9;">
          @foreach([
            ['notif_new_request','New Request Submitted','Notify admin when a new event request is submitted.',($settings['notif_new_request'] ?? '1') === '1'],
            ['notif_status_update','Request Status Updated','Notify organizer when their request is approved or rejected.',($settings['notif_status_update'] ?? '1') === '1'],
            ['notif_conflict','Schedule Conflict Detected','Alert admin when a scheduling conflict is detected.',($settings['notif_conflict'] ?? '1') === '1'],
            ['notif_daily_summary','Daily Summary Report','Send a daily digest of pending requests to admin.',($settings['notif_daily_summary'] ?? '0') === '1'],
            ['notif_reminder','Event Reminder (3 days before)','Send a reminder to organizers 3 days before their event.',($settings['notif_reminder'] ?? '1') === '1'],
          ] as $t)
          <div class="settings-toggle-row">
            <div>
              <div style="font-size:.8125rem;font-weight:600;color:#1E293B;">{{ $t[1] }}</div>
              <div style="font-size:.73rem;color:#94A3B8;margin-top:.15rem;">{{ $t[2] }}</div>
            </div>
            <button type="button" class="tsw {{ $t[3]?'on':'off' }}" onclick="toggleSwitch(this);this.nextElementSibling.value=this.classList.contains('on')?'1':'0'">
              <div class="tdot"></div>
            </button>
            <input type="hidden" name="{{ $t[0] }}" value="{{ $t[3]?'1':'0' }}"/>
          </div>
          @endforeach
        </div>
      </div>
    </div>

    <!-- BOOKING RULES -->
    <div data-tabpanel="settings" data-tabid="booking" {{ $activeTab!=='booking'?'class=hidden':'' }}>
      <div class="card" style="margin-bottom:1rem;">
        <div class="ch"><div class="ct">Booking Rules</div><div class="cs">Control how event requests are submitted and processed.</div></div>
        <div class="settings-grid-3">
          @foreach([
            ['min_advance','Min. Advance Booking (days)',$settings['min_advance'],'Minimum days before an event that a request can be submitted.'],
            ['max_advance','Max. Advance Booking (days)',$settings['max_advance'],'How far in advance a request can be submitted.'],
            ['max_duration','Max. Event Duration (hours)',$settings['max_duration'],'Maximum number of hours an event can occupy the gym.'],
            ['auto_reject_days','Auto-Reject After (days)',$settings['auto_reject_days'],'Pending requests auto-rejected if unreviewed after this many days.'],
            ['operating_start','Operating Hours Start',$settings['operating_start'],'Earliest time an event can start.'],
            ['operating_end','Operating Hours End',$settings['operating_end'],'Latest time an event must end.'],
          ] as $f)
          <div>
            <label class="fl">{{ $f[1] }}</label>
            <input name="{{ $f[0] }}" class="fi" value="{{ $f[2] }}"/>
            <p style="font-size:.68rem;color:#94A3B8;margin-top:.3rem;">{{ $f[3] }}</p>
          </div>
          @endforeach
        </div>
      </div>
    </div>

    <!-- SECURITY -->
    <div data-tabpanel="settings" data-tabid="security" {{ $activeTab!=='security'?'class=hidden':'' }}>
      <div class="card" style="margin-bottom:1rem;">
        <div class="ch"><div class="ct">Security Settings</div><div class="cs">Password policy and session management.</div></div>
        <div class="settings-grid-2" style="margin-bottom:.5rem;">
          <div>
            <label class="fl">Session Timeout (minutes)</label>
            <input name="session_timeout" type="number" class="fi" value="{{ $settings['session_timeout'] }}"/>
          </div>
          <div>
            <label class="fl">Max Login Attempts</label>
            <input name="max_login_attempts" type="number" class="fi" value="{{ $settings['max_login_attempts'] }}"/>
          </div>
          <div>
            <label class="fl">Minimum Password Length</label>
            <input name="min_password_length" type="number" class="fi" value="{{ $settings['min_password_length'] }}"/>
          </div>
          <div>
            <label class="fl">Lockout Duration (minutes)</label>
            <input name="lockout_duration" type="number" class="fi" value="{{ $settings['lockout_duration'] }}"/>
          </div>
        </div>
        <div style="border-top:1px solid #F1F5F9;">
          @foreach([
            ['require_uppercase','Require Uppercase in Password','Password must contain at least one uppercase letter.',($settings['require_uppercase'] ?? '1') === '1'],
            ['require_number','Require Number in Password','Password must contain at least one number.',($settings['require_number'] ?? '1') === '1'],
            ['log_all_actions','Log All Admin Actions','Record every admin action to the activity log.',($settings['log_all_actions'] ?? '1') === '1'],
            ['two_factor','Two-Factor Authentication','Require 2FA for admin logins (future feature).',($settings['two_factor'] ?? '0') === '1'],
          ] as $t)
          <div class="settings-toggle-row">
            <div>
              <div style="font-size:.8125rem;font-weight:600;color:#1E293B;">{{ $t[1] }}</div>
              <div style="font-size:.73rem;color:#94A3B8;margin-top:.15rem;">{{ $t[2] }}</div>
            </div>
            <button type="button" class="tsw {{ $t[3]?'on':'off' }}" onclick="toggleSwitch(this);this.nextElementSibling.value=this.classList.contains('on')?'1':'0'">
              <div class="tdot"></div>
            </button>
            <input type="hidden" name="{{ $t[0] }}" value="{{ $t[3]?'1':'0' }}"/>
          </div>
          @endforeach
        </div>
      </div>

      <!-- Change Password -->
      <div class="card">
        <div class="ch"><div class="ct">Change Admin Password</div></div>
        <div class="settings-grid-2">
          <div style="grid-column:1/-1;">
            <label class="fl">Current Password</label>
            <input type="password" name="current_password" class="fi" placeholder="Enter current password"/>
          </div>
          <div>
            <label class="fl">New Password</label>
            <input type="password" name="new_password" class="fi" placeholder="Min. 8 characters"/>
          </div>
          <div>
            <label class="fl">Confirm New Password</label>
            <input type="password" name="confirm_password" class="fi" placeholder="Repeat new password"/>
          </div>
        </div>
      </div>
    </div>

    <!-- Save bar -->
    <div style="display:flex;justify-content:flex-end;flex-wrap:wrap;gap:.75rem;margin-top:1.25rem;padding-top:1rem;border-top:1px solid #E2E8F0;">
      <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost">Discard Changes</a>
      <button type="submit" name="tab" value="{{ $activeTab }}" class="btn btn-navy">
        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        Save Settings
      </button>
    </div>

  </form>
</div>
@endsection
