@extends('layouts.master')

@section('content')
<div class="page-content">
    <div class="header d-flex justify-content-between align-items-center">
        <h2><strong>Manage Landing Page</strong></h2>
    </div>

{{-- Success Alert --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade in show" role="alert"
         style="position:absolute; right:20px; top:20px; min-width:250px;">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        {{ session('success') }}
    </div>
@endif

{{-- Validation Errors --}}
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade in show" role="alert"
         style="position:absolute; right:20px; top:20px; min-width:300px;">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <ul class="mb-0" style="padding-left:18px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <!-- Tab Menu -->
    <div class="row mt-3" style="margin-left:0px;margin-bottom:10px;">
        <div class="col">
            <ul class="custom-tabs">
                <li><button type="button" class="tab-link active" data-tab="speakers">Speakers</button></li>
                <li><button type="button" class="tab-link" data-tab="agenda">Agenda</button></li>
            </ul>
        </div>
    </div>

    <!-- Tab Content -->
    <div class="tab-content mt-3">

        <!-- SPEAKERS -->
        <div id="speakers" class="tab-pane active">
            <div class="card p-3">
                <h4 class="d-flex justify-content-between">
                    Speakers
                    <button class="btn btn-primary btn-sm open-modal" data-entity="speaker" data-target="addModal">Add Speaker</button>
                </h4>

                @if($speakers->isEmpty())
                    <div class="empty-state">
                        <div class="empty-state-icon">🎤</div>
                        <p class="empty-state-title">No speakers yet</p>
                        <p class="empty-state-sub">Speakers you add here appear on the public site's Speaking section. Until then, it shows placeholder "TBC" cards.</p>
                        <button class="btn btn-primary btn-sm open-modal" data-entity="speaker" data-target="addModal">Add the first speaker</button>
                    </div>
                @else
                <div class="table-responsive">
                  <table class="table table-striped">
                    <thead>
                      	<th>Image</th>
                        <th>Name</th>
                        <th>Designation</th>
                        <th>Organisation / Bio</th>
                        <th>Placement</th>
                        <th>Actions</th>
                    </thead>
                    <tbody>
                        @foreach($speakers as $speaker)
                        <tr>
                            <td>@if($speaker->image)<img src="{{ asset($speaker->image) }}" width="50">@endif</td>
                            <td>{{ $speaker->name }}</td>
                            <td>{{ $speaker->designation }}</td>
                            <td>{{ $speaker->organization }}</td>
                            <td>{{ $speaker->placement }}</td>
                            <td style="display:flex; justify-content:center; align-items:center; gap:8px;height:80px">
                                <button class="btn btn-sm btn-warning open-modal"
                                        data-target="editModal"
                                        data-entity="speaker"
                                        data-id="{{ $speaker->id }}"
                                        data-name="{{ $speaker->name }}"
                                        data-designation="{{ $speaker->designation }}"
                                        data-organization="{{ $speaker->organization }}"
                                        data-placement="{{ $speaker->placement }}"
                                        data-image="{{ $speaker->image ? asset($speaker->image) : '' }}">
                                    Edit
                                </button>
                                <form action="{{ route('deletespeaker') }}" method="POST">
                                    @csrf @method('DELETE')
                                    <input type="hidden" name="id" value="{{ $speaker->id }}">
                                    <button class="btn btn-sm btn-danger" type="submit" onclick="return confirm('Remove this speaker?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                  </table>
                </div>
                @endif
            </div>
        </div>

        <!-- AGENDA -->
        <div id="agenda" class="tab-pane">
            <div class="card p-3">
                <h4 class="d-flex justify-content-between">
                    Agenda
                    <button class="btn btn-primary btn-sm open-modal" data-entity="agenda" data-target="addModal">Add Agenda Item</button>
                </h4>

                @if($agenda->isEmpty())
                    <div class="empty-state">
                        <div class="empty-state-icon">🗓️</div>
                        <p class="empty-state-title">No agenda items yet</p>
                        <p class="empty-state-sub">Sessions you add here appear on the public site's Programme section, grouped by day. Until then, it shows the "Draft programme" placeholder.</p>
                        <button class="btn btn-primary btn-sm open-modal" data-entity="agenda" data-target="addModal">Add the first session</button>
                    </div>
                @else
                <div class="table-responsive">
                  <table class="table table-striped">
                    <thead>
                       <th>Day</th><th>Start</th><th>End</th><th>Speaker</th><th>Session</th><th>Description</th><th>Placement</th><th>Actions</th>
                    </thead>
                    <tbody>
                        @foreach($agenda as $item)
                        <tr>
                            <td>{{ $item->day }}</td>
                            <td>{{ $item->start_time }}</td>
                            <td>{{ $item->end_time }}</td>
                            <td>{{ $item->speaker_name }}</td>
                            <td>{{ $item->session_name }}</td>
                            <td>{{ $item->session_description }}</td>
                            <td>{{ $item->placement }}</td>
                            <td style="display:flex; justify-content:center; align-items:center; gap:8px;height:80px">
                                <button class="btn btn-sm btn-warning open-modal "
                                        data-target="editModal"
                                        data-entity="agenda"
                                        data-id="{{ $item->id }}"
                                        data-day="{{ $item->day }}"
                                        data-start_time="{{ $item->start_time }}"
                                        data-end_time="{{ $item->end_time }}"
                                        data-speaker="{{ $item->speaker_name }}"
                                        data-session="{{ $item->session_name }}"
                                        data-description="{{ $item->session_description }}"
                                        data-placement="{{ $item->placement }}">
                                    Edit
                                </button>
                                <form action="{{ route('deleteagenda') }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <input type="hidden" name="id" value="{{ $item->id }}">
                                    <button class="btn btn-sm btn-danger" type="submit" onclick="return confirm('Remove this agenda item?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                  </table>
                </div>
                @endif
            </div>
        </div>

    </div>
</div>

<!-- Dynamic Add Modal -->
<div id="addModal" class="custom-modal">
  <div class="custom-modal-content">
    <form method="POST" id="addForm" enctype="multipart/form-data">
        @csrf
        <h5 id="addModalTitle">Add</h5>
        <div id="addFormFields"></div>
        <div class="modal-actions">
            <button class="btn btn-primary">Save</button>
            <button type="button" class="btn btn-secondary close-modal">Cancel</button>
        </div>
    </form>
  </div>
</div>

<!-- Dynamic Edit Modal -->
<div id="editModal" class="custom-modal">
  <div class="custom-modal-content">
    <form method="POST" id="editForm" enctype="multipart/form-data">
        @csrf @method('PUT')
        <input type="hidden" name="id" id="editId">
        <h5 id="editModalTitle">Edit</h5>
        <div id="editFormFields"></div>
        <div class="modal-actions">
            <button class="btn btn-primary">Update</button>
            <button type="button" class="btn btn-secondary close-modal">Cancel</button>
        </div>
    </form>
  </div>
</div>

<style>
.custom-tabs { display:flex; gap:8px; list-style-type: none; padding-left: 0; }
.tab-link { padding:6px 12px; border:none; cursor:pointer; background:#eee; border-radius:6px; }
.tab-link.active { background:#319db5; color:#fff; }
.tab-pane { display:none; }
.tab-pane.active { display:block; }

.empty-state { text-align:center; padding:48px 20px; }
.empty-state-icon { font-size:34px; margin-bottom:10px; }
.empty-state-title { font-weight:600; font-size:16px; margin-bottom:4px; }
.empty-state-sub { color:#777; max-width:420px; margin:0 auto 16px; font-size:13.5px; line-height:1.5; }

/* Custom modal */
.custom-modal {
  display:none;
  position:fixed; top:0; left:0; width:100%; height:100%;
  background:rgba(0,0,0,0.5);
  justify-content:center  !important; align-items:center  !important;
  z-index:9999;
}
.custom-modal.show { display:flex  !important;  }
.custom-modal-content {
  background:#fff;
  padding:20px;
  border-radius:8px;
  width:420px;
  max-height:90vh;
  overflow:auto;
}
.modal-actions { margin-top:15px; text-align:right; }
input, textarea{margin-bottom:10px}
</style>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Tab switching
    document.querySelectorAll(".tab-link").forEach(btn => {
        btn.addEventListener("click", function() {
            document.querySelectorAll(".tab-link").forEach(b => b.classList.remove("active"));
            document.querySelectorAll(".tab-pane").forEach(p => p.classList.remove("active"));
            this.classList.add("active");
            document.getElementById(this.dataset.tab).classList.add("active");
        });
    });

    // Open modal
    document.querySelectorAll(".open-modal").forEach(btn => {
        btn.addEventListener("click", function() {
            const target = document.getElementById(this.dataset.target);
            target.classList.add("show");
            const entity = this.dataset.entity;

            if(target.id === "addModal") {
                const form = document.getElementById('addForm');
                const fields = document.getElementById('addFormFields');
                const title = document.getElementById('addModalTitle');

               if(entity === 'speaker') {
                    form.action = "{{ route('storespeaker')}}";
                    title.innerText = "Add Speaker";
                    fields.innerHTML = `
                        <input type="text" name="name" class="form-control mb-2" placeholder="Name" required>
                        <input type="text" name="designation" class="form-control mb-2" placeholder="Designation (e.g. Authority Chief Executive, NMDPRA)">
                        <textarea name="organization" class="form-control mb-2" placeholder="Organisation / short bio"></textarea>
                        <input type="number" name="placement" class="form-control mb-2" placeholder="Placement (display order)">
                        <input type="file" name="image" class="form-control mb-2" accept="image/*">
                    `;
                }
                if(entity === 'agenda') {
                    form.action = "{{ route('storeagenda')}}";
                    title.innerText = "Add Agenda Item";
                    fields.innerHTML = `
                        <input type="text" name="day" class="form-control mb-2" placeholder="Day (e.g. Day 01 — 11 Aug)" required>
                        <input type="time" name="start_time" class="form-control mb-2" required>
                        <input type="time" name="end_time" class="form-control mb-2" required>
                        <input type="text" name="speaker_name" class="form-control mb-2" placeholder="Speaker Name (optional)">
                        <input type="text" name="session_name" class="form-control mb-2" placeholder="Session Name" required>
                        <textarea name="session_description" class="form-control mb-2" placeholder="Session Description (optional)"></textarea>
                        <input type="number" name="placement" class="form-control mb-2" placeholder="Placement (display order)">
                        <input type="file" name="image" class="form-control mb-2" accept="image/*">
                    `;
                }
            }

            if(target.id === "editModal") {
                const form = document.getElementById('editForm');
                const fields = document.getElementById('editFormFields');
                const title = document.getElementById('editModalTitle');
                const idField = document.getElementById('editId');

                idField.value = this.dataset.id;

                if(entity === 'speaker') {
                    form.action = "{{ route('updatespeaker')}}";
                    title.innerText = "Edit Speaker";
                    fields.innerHTML = `
                        <input type="text" name="name" value="${this.dataset.name}" class="form-control mb-2" placeholder="Name" required>
                        <input type="text" name="designation" value="${this.dataset.designation}" class="form-control mb-2" placeholder="Designation">
                        <textarea name="organization" class="form-control mb-2" placeholder="Organisation / short bio">${this.dataset.organization}</textarea>
                        <input type="number" name="placement" value="${this.dataset.placement}" class="form-control mb-2" placeholder="Placement">
                        <div class="mb-2">
                            ${this.dataset.image ? `<small>Current Image:</small><br><img src="${this.dataset.image}" width="80" class="mb-2">` : ''}
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>
                    `;
                }
                if(entity === 'agenda') {
                    form.action = "{{ route('updateagenda')}}";
                    title.innerText = "Edit Agenda Item";
                    fields.innerHTML = `
                        <input type="text" name="day" value="${this.dataset.day}" class="form-control mb-2" placeholder="Day" required>
                        <input type="time" name="start_time" value="${this.dataset.start_time}" class="form-control mb-2" required>
						<input type="time" name="end_time" value="${this.dataset.end_time}" class="form-control mb-2" required>
                        <input type="text" name="speaker_name" value="${this.dataset.speaker}" class="form-control mb-2" placeholder="Speaker Name">
                        <input type="text" name="session_name" value="${this.dataset.session}" class="form-control mb-2" placeholder="Session Name" required>
                        <textarea name="session_description" class="form-control mb-2" placeholder="Session Description">${this.dataset.description}</textarea>
                        <input type="number" name="placement" value="${this.dataset.placement}" class="form-control mb-2" placeholder="Placement">
                    `;
                }
            }
        });
    });

    // Close modal
    document.querySelectorAll(".close-modal").forEach(btn => {
        btn.addEventListener("click", function() {
            this.closest(".custom-modal").classList.remove("show");
        });
    });
});
</script>
@endsection
