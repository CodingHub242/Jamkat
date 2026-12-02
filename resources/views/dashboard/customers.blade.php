@extends('dashboard.layout')

@section('title', 'Customers')
@section('page-title', 'Customers')

@section('content')

    <div class="page-head">
        <div>
            <span class="eyebrow">People</span>
            <h2>Customers</h2>
            <p>Manage everyone who buys from Jamkat.</p>
        </div>
        <button class="btn btn-primary btn-sm" data-modal-open="customerModal">
            + Add customer
        </button>
    </div>

    <div class="panel">
        <div class="toolbar">
            <input type="search" placeholder="Search customers…">
            <select>
                <option>All customers</option>
                <option>Active</option>
                <option>Archived</option>
            </select>
        </div>

        <div style="overflow-x:auto;">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Orders</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach([
                        ['Ama Mensah', 'ama.m@example.com', '+233 24 000 0001', '12', 'Jan 2025'],
                        ['Kofi Boateng', 'kofi.b@example.com', '+233 24 000 0002', '4', 'Mar 2025'],
                        ['Efua Owusu', 'efua.o@example.com', '+233 24 000 0003', '27', 'Nov 2024'],
                        ['Yaw Asante', 'yaw.a@example.com', '+233 24 000 0004', '2', 'Aug 2025'],
                        ['Akua Sarpong', 'akua.s@example.com', '+233 24 000 0005', '9', 'Feb 2025'],
                    ] as $c)
                        <tr>
                            <td><strong>{{ $c[0] }}</strong></td>
                            <td class="muted">{{ $c[1] }}</td>
                            <td class="muted">{{ $c[2] }}</td>
                            <td>{{ $c[3] }}</td>
                            <td class="muted">{{ $c[4] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

@endsection

@push('modals')
<div class="dash-modal" id="customerModal">
    <div class="modal-box">
        <div class="modal-head">
            <h3>Add customer</h3>
            <button class="modal-close" data-modal-close aria-label="Close">&times;</button>
        </div>
        <form onsubmit="event.preventDefault(); this.closest('.dash-modal').classList.remove('open');">
            <div class="modal-body">
                <div class="form-grid">
                    <div class="field">
                        <label>Full name</label>
                        <input type="text" placeholder="e.g. Ama Mensah" required>
                    </div>
                    <div class="field">
                        <label>Phone</label>
                        <input type="tel" placeholder="+233 …" required>
                    </div>
                    <div class="field full">
                        <label>Email</label>
                        <input type="email" placeholder="name@example.com">
                    </div>
                    <div class="field full">
                        <label>Address / note</label>
                        <textarea rows="2" placeholder="Optional"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);" data-modal-close>Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm">Save customer</button>
            </div>
        </form>
    </div>
</div>
@endpush