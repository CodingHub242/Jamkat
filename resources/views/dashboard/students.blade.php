@extends('dashboard.layout')

@section('title', 'Students')
@section('page-title', 'Students')

@section('content')

    <div class="page-head">
        <div>
            <span class="eyebrow">Training</span>
            <h2>Students</h2>
            <p>People enrolled in Jamkat repair training.</p>
        </div>
        <button class="btn btn-primary btn-sm" data-modal-open="studentModal">
            + Add student
        </button>
    </div>

    <div class="panel">
        <div class="toolbar">
            <input type="search" placeholder="Search students…">
            <select>
                <option>All batches</option>
                <option>Batch A</option>
                <option>Batch B</option>
            </select>
        </div>

        <div style="overflow-x:auto;">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Batch</th>
                        <th>Phone</th>
                        <th>Progress</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach([
                        ['Kwesi Appiah', 'Batch A', '+233 24 111 0001', '72%', 'paid'],
                        ['Adwoa Asante', 'Batch A', '+233 24 111 0002', '45%', 'paid'],
                        ['Kojo Antwi', 'Batch B', '+233 24 111 0003', '18%', 'pending'],
                        ['Abena Osei', 'Batch B', '+233 24 111 0004', '90%', 'paid'],
                    ] as $s)
                        <tr>
                            <td><strong>{{ $s[0] }}</strong></td>
                            <td>{{ $s[1] }}</td>
                            <td class="muted">{{ $s[2] }}</td>
                            <td>
                                <div style="height:7px;background:var(--line);border-radius:99px;overflow:hidden;max-width:120px;">
                                    <div style="height:100%;width:{{ $s[3] }};background:var(--orange);"></div>
                                </div>
                                <small class="muted">{{ $s[3] }}</small>
                            </td>
                            <td>
                                <span class="badge badge-{{ $s[4] }}">{{ ucfirst($s[4]) }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

@endsection

@push('modals')
<div class="dash-modal" id="studentModal">
    <div class="modal-box">
        <div class="modal-head">
            <h3>Add student</h3>
            <button class="modal-close" data-modal-close aria-label="Close">&times;</button>
        </div>
        <form onsubmit="event.preventDefault(); this.closest('.dash-modal').classList.remove('open');">
            <div class="modal-body">
                <div class="form-grid">
                    <div class="field">
                        <label>Full name</label>
                        <input type="text" placeholder="e.g. Kwesi Appiah" required>
                    </div>
                    <div class="field">
                        <label>Phone</label>
                        <input type="tel" placeholder="+233 …" required>
                    </div>
                    <div class="field">
                        <label>Batch</label>
                        <select required>
                            <option>Batch A</option>
                            <option>Batch B</option>
                            <option>Batch C</option>
                        </select>
                    </div>
                    <div class="field">
                        <label>Status</label>
                        <select>
                            <option>Pending</option>
                            <option>Paid</option>
                            <option>Completed</option>
                        </select>
                    </div>
                    <div class="field full">
                        <label>Note</label>
                        <textarea rows="2" placeholder="Optional"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);" data-modal-close>Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm">Save student</button>
            </div>
        </form>
    </div>
</div>
@endpush