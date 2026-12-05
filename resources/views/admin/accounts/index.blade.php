@extends('admin.layouts.app')
@section('title','Accounts')
@section('breadcrumb','Accounts')
@section('content')

<style>
.acc-page { padding: 1.35rem 1.5rem 2.5rem; max-width: 1380px; margin: 0 auto; }
@media(max-width:860px){ .acc-page { padding: 1rem 1rem 6rem; } }

/* Sticky toolbar */
.acc-toolbar {
  position: sticky; top: 60px; z-index: 40;
  background: #F4F6FA;
  padding: .75rem 0 .875rem;
  margin-bottom: .75rem;
  display: flex; align-items: center;
  justify-content: space-between; gap: .75rem;
  flex-wrap: wrap;
}
@media(max-width:860px){ .acc-toolbar { top: 56px; } }
@media(max-width:600px){
  .acc-toolbar .btn { width: 100%; justify-content: center; }
}

/* Stat strip */
.acc-stats {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: .75rem;
  margin-bottom: 1.25rem;
}
.acc-stat {
  min-width: 0;
  background: #fff; border: 1px solid rgba(15,34,64,.07);
  border-radius: 1rem; padding: .9rem 1rem;
  display: flex; flex-direction: column; gap: .25rem;
  box-shadow: 0 1px 3px rgba(15,34,64,.04), 0 4px 12px rgba(15,34,64,.02);
}
@media(max-width:600px){
  .acc-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
.acc-stat-num { font-size: 1.5rem; font-weight: 800; color: #0f2240; line-height: 1; }
.acc-stat-lbl { font-size: .68rem; font-weight: 700; color: #94A3B8; text-transform: uppercase; letter-spacing: .07em; }

/* Search bar */
.acc-search {
  background: #fff; border: 1px solid rgba(15,34,64,.07);
  border-radius: 1rem; padding: .75rem 1rem;
  display: flex; align-items: center; gap: .625rem;
  margin-bottom: 1.25rem; flex-wrap: wrap;
  box-shadow: 0 1px 3px rgba(15,34,64,.04);
}
.sbox-acc {
  display: flex; align-items: center; gap: .5rem;
  background: #F8FAFC; border: 1px solid #E2E8F0;
  border-radius: .625rem; padding: .48rem .875rem;
  flex: 1; min-width: 0;
}
.sbox-acc input { background: transparent; border: none; outline: none; font-size: .8125rem; color: #374151; width: 100%; font-family: 'Inter', sans-serif; }
.sbox-acc svg  { width: 14px; height: 14px; color: #94A3B8; flex-shrink: 0; }

/* Account cards (mobile) */
.acc-card-list { display: none; flex-direction: column; gap: .75rem; }
@media(max-width:768px){
  .acc-table-wrap { display: none; }
  .acc-card-list  { display: flex; }
}
.acc-card {
  background: #fff; border: 1px solid rgba(15,34,64,.07);
  border-radius: 1rem; overflow: hidden;
  box-shadow: 0 1px 3px rgba(15,34,64,.04), 0 6px 16px rgba(15,34,64,.025);
}
.acc-card-head {
  display: flex; align-items: center; gap: .875rem;
  padding: .875rem 1rem;
}
.acc-avatar {
  width: 42px; height: 42px; border-radius: 50%;
  background: #0f2240; color: #fff;
  font-size: .875rem; font-weight: 800;
  display: flex; align-items: center; justify-content: center;
  flex-shrink: 0;
}
.acc-card-name { font-size: .875rem; font-weight: 700; color: #1E293B; overflow-wrap: anywhere; }
.acc-card-email { font-size: .73rem; color: #94A3B8; margin-top: .1rem; overflow-wrap: anywhere; }
.acc-card-meta {
  display: flex; align-items: center; gap: .5rem;
  padding: .625rem 1rem;
  border-top: 1px solid #F1F5F9;
  background: #F8FAFC;
  flex-wrap: wrap;
}
.acc-card-actions {
  display: flex; gap: .5rem; padding: .625rem 1rem; flex-wrap: wrap;
  border-top: 1px solid #F1F5F9;
}
.acc-card-actions .btn { flex: 1; min-width: 82px; justify-content: center; font-size: .75rem; }

/* Role badge colors */
.role-admin { background: #EFF6FF; color: #1D4ED8; }
.role-staff  { background: #F0FDF4; color: #15803D; }

/* Status dot */
.status-dot { width: 7px; height: 7px; border-radius: 50%; display: inline-block; }
.status-on  { background: #10B981; }
.status-off { background: #CBD5E1; }
</style>

<div class="acc-page">

  {{-- Toolbar --}}
  <div class="acc-toolbar">
    <div>
      <h1 class="pgtitle" style="font-size:1.1rem;">User Accounts</h1>
      <p class="pgsub" style="font-size:.75rem;">Manage admin and staff accounts.</p>
    </div>
    <button onclick="openModal('addAccount')" class="btn btn-navy btn-sm">
      <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
      Add Account
    </button>
  </div>

  {{-- Stats --}}
  <div class="acc-stats">
    <div class="acc-stat">
      <div class="acc-stat-num">{{ $counts['total'] }}</div>
      <div class="acc-stat-lbl">Total</div>
    </div>
    <div class="acc-stat">
      <div class="acc-stat-num" style="color:#1D4ED8;">{{ $counts['admin'] }}</div>
      <div class="acc-stat-lbl">Admins</div>
    </div>
    <div class="acc-stat">
      <div class="acc-stat-num" style="color:#15803D;">{{ $counts['staff'] }}</div>
      <div class="acc-stat-lbl">Staff</div>
    </div>
    <div class="acc-stat">
      <div class="acc-stat-num" style="color:#10B981;">{{ $counts['active'] }}</div>
      <div class="acc-stat-lbl">Active</div>
    </div>
  </div>

  {{-- Search + Role filter --}}
  <form method="GET" action="{{ route('admin.accounts.index') }}" class="acc-search">
    <div class="sbox-acc" style="flex:1;">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
      <input name="q" value="{{ request('q') }}" placeholder="Search by name or email…" autocomplete="off"/>
      @if(request('q') || request('role'))
        <a href="{{ route('admin.accounts.index') }}" style="color:#94A3B8;text-decoration:none;display:flex;align-items:center;">
          <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </a>
      @endif
    </div>
    <div style="position:relative;flex-shrink:0;">
      <select name="role" onchange="this.form.submit()"
              style="appearance:none;-webkit-appearance:none;padding:.48rem 2.1rem .48rem .8rem;border:1px solid #E2E8F0;border-radius:.5rem;font-size:.8rem;font-weight:500;color:#374151;background:#F8FAFC;cursor:pointer;outline:none;font-family:'Inter',sans-serif;">
        <option value="">All Roles</option>
        <option value="admin" {{ request('role')==='admin'?'selected':'' }}>Admin</option>
        <option value="staff" {{ request('role')==='staff'?'selected':'' }}>Staff</option>
      </select>
      <svg style="position:absolute;right:.5rem;top:50%;transform:translateY(-50%);pointer-events:none;width:12px;height:12px;color:#64748B;"
           fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
      </svg>
    </div>
    <button type="submit" style="display:none;"></button>
  </form>

  {{-- ══ DESKTOP TABLE ══ --}}
  <div class="card acc-table-wrap" style="overflow:hidden;">
    <div style="overflow-x:auto;">
      <table class="tbl">
        <thead><tr>
          <th>Account</th>
          <th>Email</th>
          <th>Role</th>
          <th>Status</th>
          <th>Last Login</th>
          <th>Actions</th>
        </tr></thead>
        <tbody>
          @forelse($accounts as $a)
          <tr>
            <td>
              <div style="display:flex;align-items:center;gap:.75rem;">
                <div style="width:34px;height:34px;border-radius:50%;background:#0f2240;color:#fff;font-size:.75rem;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                  {{ strtoupper(substr($a->name,0,2)) }}
                </div>
                <div>
                  <div style="font-size:.8125rem;font-weight:600;color:#1E293B;">{{ $a->name }}</div>
                  @if($a->id == session('admin_id'))
                    <div style="font-size:.68rem;color:#C6922A;font-weight:600;">You</div>
                  @endif
                </div>
              </div>
            </td>
            <td style="font-size:.8rem;color:#374151;">{{ $a->email }}</td>
            <td>
              <span class="bdg {{ $a->role==='admin' ? 'role-admin' : 'role-staff' }}" style="font-size:.68rem;">
                {{ $a->role === 'admin' ? 'Administrator' : 'MGSO Staff' }}
              </span>
            </td>
            <td>
              <span style="display:inline-flex;align-items:center;gap:.35rem;font-size:.78rem;color:{{ $a->is_active ? '#10B981' : '#94A3B8' }};font-weight:600;">
                <span class="status-dot {{ $a->is_active ? 'status-on' : 'status-off' }}"></span>
                {{ $a->is_active ? 'Active' : 'Inactive' }}
              </span>
            </td>
            <td style="font-size:.78rem;color:#94A3B8;white-space:nowrap;">
              {{ $a->last_login_at ? \Carbon\Carbon::parse($a->last_login_at)->diffForHumans() : 'Never' }}
            </td>
            <td>
              <div style="display:flex;gap:.3rem;flex-wrap:wrap;">
                <button onclick="openModal('edit_{{ $a->id }}')" class="btn btn-ghost btn-xs">
                  <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/></svg>
                  Edit
                </button>
                <form method="POST" action="{{ route('admin.accounts.toggle', $a->id) }}" style="display:inline;">
                  @csrf @method('PATCH')
                  <button type="submit" class="btn btn-xs" style="{{ $a->is_active ? 'background:#FEF3C7;color:#92400E;' : 'background:#D1FAE5;color:#065F46;' }}">
                    {{ $a->is_active ? 'Deactivate' : 'Activate' }}
                  </button>
                </form>
                <button onclick="openModal('reset_{{ $a->id }}')" class="btn btn-xs" style="background:#EFF6FF;color:#1D4ED8;">
                  <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                  Reset PW
                </button>
                @if($a->id != session('admin_id'))
                <form method="POST" action="{{ route('admin.accounts.destroy', $a->id) }}"
                      onsubmit="return confirm('Remove this account? This cannot be undone.')">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-xs" style="background:#FEE2E2;color:#991B1B;">
                    <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                  </button>
                </form>
                @endif
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="6" style="text-align:center;padding:3rem;color:#94A3B8;font-size:.875rem;">No accounts found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div style="padding:.75rem 1.25rem;border-top:1px solid #F1F5F9;background:#F8FAFC;">
      <span style="font-size:.78rem;color:#94A3B8;">{{ $accounts->count() }} of {{ $counts['total'] }} accounts</span>
    </div>
  </div>

  {{-- ══ MOBILE CARDS ══ --}}
  <div class="acc-card-list">
    @forelse($accounts as $a)
    <div class="acc-card">
      <div class="acc-card-head">
        <div class="acc-avatar">{{ strtoupper(substr($a->name,0,2)) }}</div>
        <div style="flex:1;min-width:0;">
          <div class="acc-card-name">{{ $a->name }} @if($a->id==session('admin_id')) <span style="font-size:.68rem;color:#C6922A;">(You)</span> @endif</div>
          <div class="acc-card-email">{{ $a->email }}</div>
        </div>
        <span style="display:inline-flex;align-items:center;gap:.3rem;font-size:.72rem;font-weight:600;color:{{ $a->is_active ? '#10B981' : '#94A3B8' }};">
          <span class="status-dot {{ $a->is_active ? 'status-on' : 'status-off' }}"></span>
          {{ $a->is_active ? 'Active' : 'Inactive' }}
        </span>
      </div>
      <div class="acc-card-meta">
        <span class="bdg {{ $a->role==='admin' ? 'role-admin' : 'role-staff' }}" style="font-size:.68rem;">
          {{ $a->role === 'admin' ? 'Administrator' : 'MGSO Staff' }}
        </span>
        <span style="font-size:.72rem;color:#94A3B8;margin-left:auto;">
          Last login: {{ $a->last_login_at ? \Carbon\Carbon::parse($a->last_login_at)->diffForHumans() : 'Never' }}
        </span>
      </div>
      <div class="acc-card-actions">
        <button onclick="openModal('edit_{{ $a->id }}')" class="btn btn-ghost btn-xs">
          <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
          Edit
        </button>
        <form method="POST" action="{{ route('admin.accounts.toggle', $a->id) }}" style="flex:1;">
          @csrf @method('PATCH')
          <button type="submit" class="btn btn-xs" style="width:100%;justify-content:center;{{ $a->is_active ? 'background:#FEF3C7;color:#92400E;' : 'background:#D1FAE5;color:#065F46;' }}">
            {{ $a->is_active ? 'Deactivate' : 'Activate' }}
          </button>
        </form>
        <button onclick="openModal('reset_{{ $a->id }}')" class="btn btn-xs" style="background:#EFF6FF;color:#1D4ED8;">Reset PW</button>
        @if($a->id != session('admin_id'))
        <form method="POST" action="{{ route('admin.accounts.destroy', $a->id) }}"
              onsubmit="return confirm('Remove this account?')">
          @csrf @method('DELETE')
          <button type="submit" class="btn btn-xs" style="background:#FEE2E2;color:#991B1B;">
            <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
          </button>
        </form>
        @endif
      </div>
    </div>
    @empty
    <div style="text-align:center;padding:3rem;color:#94A3B8;font-size:.875rem;">No accounts found.</div>
    @endforelse
  </div>

</div>

{{-- ══ ADD ACCOUNT MODAL ══ --}}
<div id="addAccount" class="mback hidden">
  <div class="mbox" style="max-width:440px;">
    <div class="mhead">
      <div>
        <div style="font-size:.95rem;font-weight:800;color:#0f2240;">Add New Account</div>
        <div style="font-size:.73rem;color:#94A3B8;margin-top:.1rem;">Create an admin or staff account</div>
      </div>
      <button onclick="closeModal('addAccount')" style="background:#F1F5F9;border:none;cursor:pointer;width:28px;height:28px;border-radius:.375rem;font-size:1.1rem;color:#64748B;display:flex;align-items:center;justify-content:center;">&times;</button>
    </div>
    <form method="POST" action="{{ route('admin.accounts.store') }}">
      @csrf
      <div class="mbody" style="display:flex;flex-direction:column;gap:.875rem;">
        <div>
          <label class="fl">Full Name <span style="color:#EF4444;">*</span></label>
          <input name="name" class="fi" required placeholder="e.g. Juan dela Cruz"/>
        </div>
        <div>
          <label class="fl">Email Address <span style="color:#EF4444;">*</span></label>
          <input type="email" name="email" class="fi" required placeholder="user@mgso.gov.ph"/>
        </div>
        <div>
          <label class="fl">Role <span style="color:#EF4444;">*</span></label>
          <select name="role" class="fi" required>
            <option value="">Select role…</option>
            <option value="admin">Administrator — Full access</option>
            <option value="staff">MGSO Staff — Limited access</option>
          </select>
        </div>
        <div>
          <label class="fl">Password <span style="color:#EF4444;">*</span></label>
          <input type="password" name="password" class="fi" required placeholder="Min. 8 characters"/>
        </div>
        <div>
          <label class="fl">Confirm Password <span style="color:#EF4444;">*</span></label>
          <input type="password" name="password_confirmation" class="fi" required placeholder="Repeat password"/>
        </div>
      </div>
      <div class="mfoot">
        <button type="button" onclick="closeModal('addAccount')" class="btn btn-ghost btn-sm">Cancel</button>
        <button type="submit" class="btn btn-navy btn-sm">Create Account</button>
      </div>
    </form>
  </div>
</div>

{{-- ══ EDIT / RESET PW MODALS per account ══ --}}
@foreach($accounts as $a)

<div id="edit_{{ $a->id }}" class="mback hidden">
  <div class="mbox" style="max-width:420px;">
    <div class="mhead">
      <div>
        <div style="font-size:.95rem;font-weight:800;color:#0f2240;">Edit Account</div>
        <div style="font-size:.73rem;color:#94A3B8;margin-top:.1rem;">{{ $a->email }}</div>
      </div>
      <button onclick="closeModal('edit_{{ $a->id }}')" style="background:#F1F5F9;border:none;cursor:pointer;width:28px;height:28px;border-radius:.375rem;font-size:1.1rem;color:#64748B;display:flex;align-items:center;justify-content:center;">&times;</button>
    </div>
    <form method="POST" action="{{ route('admin.accounts.update', $a->id) }}">
      @csrf @method('PATCH')
      <div class="mbody" style="display:flex;flex-direction:column;gap:.875rem;">
        <div>
          <label class="fl">Full Name</label>
          <input name="name" class="fi" value="{{ $a->name }}" required/>
        </div>
        <div>
          <label class="fl">Email Address</label>
          <input type="email" name="email" class="fi" value="{{ $a->email }}" required/>
        </div>
        <div>
          <label class="fl">Role</label>
          <select name="role" class="fi" {{ $a->id==session('admin_id') ? 'disabled' : '' }}>
            <option value="admin"  {{ $a->role==='admin' ? 'selected' : '' }}>Administrator</option>
            <option value="staff"  {{ $a->role==='staff' ? 'selected' : '' }}>MGSO Staff</option>
          </select>
          @if($a->id==session('admin_id'))
            <input type="hidden" name="role" value="{{ $a->role }}"/>
            <p style="font-size:.7rem;color:#94A3B8;margin-top:.25rem;">You cannot change your own role.</p>
          @endif
        </div>
      </div>
      <div class="mfoot">
        <button type="button" onclick="closeModal('edit_{{ $a->id }}')" class="btn btn-ghost btn-sm">Cancel</button>
        <button type="submit" class="btn btn-navy btn-sm">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<div id="reset_{{ $a->id }}" class="mback hidden">
  <div class="mbox" style="max-width:400px;">
    <div class="mhead">
      <div>
        <div style="font-size:.95rem;font-weight:800;color:#0f2240;">Reset Password</div>
        <div style="font-size:.73rem;color:#94A3B8;margin-top:.1rem;">{{ $a->name }}</div>
      </div>
      <button onclick="closeModal('reset_{{ $a->id }}')" style="background:#F1F5F9;border:none;cursor:pointer;width:28px;height:28px;border-radius:.375rem;font-size:1.1rem;color:#64748B;display:flex;align-items:center;justify-content:center;">&times;</button>
    </div>
    <form method="POST" action="{{ route('admin.accounts.reset-password', $a->id) }}">
      @csrf @method('PATCH')
      <div class="mbody" style="display:flex;flex-direction:column;gap:.875rem;">
        <div style="background:#FEF3C7;border:1px solid #FDE68A;border-radius:.5rem;padding:.7rem 1rem;font-size:.8rem;color:#92400E;display:flex;gap:.5rem;">
          <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
          The user will need to use the new password on their next login.
        </div>
        <div>
          <label class="fl">New Password <span style="color:#EF4444;">*</span></label>
          <input type="password" name="new_password" class="fi" required placeholder="Min. 8 characters"/>
        </div>
        <div>
          <label class="fl">Confirm New Password <span style="color:#EF4444;">*</span></label>
          <input type="password" name="new_password_confirmation" class="fi" required placeholder="Repeat password"/>
        </div>
      </div>
      <div class="mfoot">
        <button type="button" onclick="closeModal('reset_{{ $a->id }}')" class="btn btn-ghost btn-sm">Cancel</button>
        <button type="submit" class="btn btn-navy btn-sm">Reset Password</button>
      </div>
    </form>
  </div>
</div>

@endforeach

@endsection
