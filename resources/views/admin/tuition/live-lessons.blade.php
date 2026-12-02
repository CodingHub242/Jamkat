@extends('admin.tuition.layout')

@section('title', 'Live Lessons')
@section('page-title', 'Live Lessons Management')

@section('styles')
<style>
    .lesson-card {
        border: none;
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 15px;
        background: white;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
    }
    
    .lesson-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
    }
    
    .lesson-card.live {
        border: 2px solid var(--danger-color);
        background: linear-gradient(135deg, #fdeaec, #fadbd8);
    }
    
    .lesson-card.scheduled {
        border-left: 4px solid var(--secondary-color);
    }
    
    .lesson-card.completed {
        border-left: 4px solid #95a5a6;
        opacity: 0.8;
    }
    
    .subject-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 15px;
        font-size: 0.8rem;
        font-weight: 500;
        background: linear-gradient(135deg, #e8f4fd, #d4ecf9);
        color: var(--secondary-color);
    }
    
    .live-badge {
        background: linear-gradient(135deg, #e74c3c, #c0392b);
        color: white;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 0.7rem;
        font-weight: 700;
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0% { opacity: 1; }
        50% { opacity: 0.6; }
        100% { opacity: 1; }
    }
    
    .start-btn {
        background: linear-gradient(135deg, #e74c3c, #c0392b);
        border: none;
        padding: 10px 25px;
        border-radius: 25px;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .start-btn:hover {
        transform: scale(1.05);
        box-shadow: 0 5px 20px rgba(231, 76, 60, 0.4);
        color: white;
    }
    
    .schedule-btn {
        background: linear-gradient(135deg, var(--secondary-color), #2980b9);
        border: none;
        padding: 10px 25px;
        border-radius: 25px;
        color: white;
        font-weight: 600;
    }
    
    /* Jitsi Container */
    #jaas-container {
        width: 100%;
        background: #000;
    }
</style>
@endsection

@section('content')
<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 style="color: var(--primary-color);"><i class="fas fa-video me-2"></i>Live Lessons</h4>
        <p class="text-muted mb-0">Manage live video lessons with students</p>
    </div>
    <button class="schedule-btn" data-bs-toggle="modal" data-bs-target="#scheduleLessonModal">
        <i class="fas fa-plus me-2"></i>Schedule Lesson
    </button>
</div>

<!-- Live Now Section -->
<div class="row mb-4">
    <div class="col-12">
        <h5 class="mb-3" style="color: var(--danger-color);">
            <i class="fas fa-broadcast-tower me-2"></i>Happening Now
        </h5>
        @forelse($liveLessons->where('status', 'live') as $lesson)
        <div class="lesson-card live">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <div class="d-flex align-items-center mb-2">
                        <span class="live-badge me-2"><i class="fas fa-circle me-1"></i>LIVE</span>
                        <span class="subject-badge">{{ $lesson->subject }}</span>
                    </div>
                    <h5 class="mb-1">{{ $lesson->title }}</h5>
                    <p class="text-muted mb-0">
                        <i class="fas fa-clock me-1"></i> Started {{ $lesson->scheduled_at->diffForHumans() }}
                    </p>
                </div>
                <div class="col-md-5 text-md-end">
                    <button type="button" class="btn btn-sm me-2" style="background: var(--primary-color); color: white;" onclick="editLesson({{ $lesson->id }})">
                        <i class="fas fa-edit me-1"></i> Edit
                    </button>
                    <a href="#" class="start-btn me-2" data-bs-toggle="modal" data-bs-target="#joinClassModal">
                        <i class="fas fa-video me-2"></i>Join Class
                    </a>
                    <form action="{{ route('admin.end-lesson', $lesson->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to end this lesson?')">
                        @csrf
                        <button type="submit" class="btn btn-sm" style="background: #95a5a6; color: white;">
                            <i class="fas fa-stop me-1"></i> End Lesson
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <p class="text-muted">No live lessons at the moment</p>
        @endforelse
    </div>
</div>

<!-- Scheduled Lessons -->
<div class="row">
    <div class="col-12">
        <h5 class="mb-3" style="color: var(--primary-color);">
            <i class="fas fa-calendar-alt me-2"></i>Scheduled Lessons
        </h5>
        @forelse($liveLessons->where('status', 'scheduled') as $lesson)
        <div class="lesson-card scheduled">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="d-flex align-items-center mb-2">
                        <span class="subject-badge">{{ $lesson->subject }}</span>
                    </div>
                    <h5 class="mb-1">{{ $lesson->title }}</h5>
                    <p class="text-muted mb-0">
                        <i class="fas fa-clock me-1"></i> {{ $lesson->scheduled_at->format('M d, Y - h:i A') }}
                    </p>
                </div>
                <div class="col-md-3">
                    <p class="text-muted mb-0">
                        <i class="fas fa-users me-1"></i> {{ $lesson->class_level }}
                    </p>
                </div>
                <div class="col-md-3 text-md-end">
                    <button type="button" class="btn btn-sm" style="background: var(--primary-color); color: white;" onclick="editLesson({{ $lesson->id }})">
                        <i class="fas fa-edit me-1"></i> Edit
                    </button>
                    <form action="{{ route('admin.start-lesson', $lesson->id) }}" method="POST" style="display:inline;" onsubmit="this.querySelector('button').disabled=true; this.querySelector('button').innerHTML='<i class=\"fas fa-spinner fa-spin\"></i>
                        @csrf
                        <button type="submit" class="btn btn-sm" style="background: var(--danger-color); color: white;">
                            <i class="fas fa-play me-1"></i> Start Now
                        </button>
                    </form>
                    <form action="{{ route('admin.delete-lesson', $lesson->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="fas fa-trash me-1"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <p class="text-muted">No scheduled lessons</p>
        @endforelse
    </div>
</div>

<!-- Schedule Lesson Modal -->
<div class="modal fade" id="scheduleLessonModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white;">
                <h5 class="modal-title"><i class="fas fa-video me-2"></i>Schedule Live Lesson</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.create-live') }}" method="POST">
                @csrf
                <div class="modal-body">
                    @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    <div class="mb-3">
                        <label class="form-label">Lesson Title</label>
                        <input type="text" class="form-control" name="title" placeholder="e.g., Algebra Fundamentals" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subject</label>
                        <select class="form-select" name="subject" required>
                            <option value="">Select Subject</option>
                            <option value="Mathematics">Mathematics</option>
                            <option value="English Language">English Language</option>
                            <option value="Science">Science</option>
                            <option value="Social Studies">Social Studies</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Class Level</label>
                        <select class="form-select" name="class_level" required>
                            <option value="">Select Class Level</option>
                            <optgroup label="Primary School">
                                <option value="Primary 1">Primary 1</option>
                                <option value="Primary 2">Primary 2</option>
                                <option value="Primary 3">Primary 3</option>
                                <option value="Primary 4">Primary 4</option>
                                <option value="Primary 5">Primary 5</option>
                                <option value="Primary 6">Primary 6</option>
                            </optgroup>
                            <optgroup label="Junior High School">
                                <option value="JHS 1">JHS 1</option>
                                <option value="JHS 2">JHS 2</option>
                                <option value="JHS 3">JHS 3</option>
                            </optgroup>
                            <optgroup label="Senior High School">
                                <option value="SHS 1">SHS 1</option>
                                <option value="SHS 2">SHS 2</option>
                                <option value="SHS 3">SHS 3</option>
                            </optgroup>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date & Time</label>
                        <input type="datetime-local" class="form-control" name="scheduled_at" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Meeting Link</label>
                        <input type="url" class="form-control" name="meeting_link" value="https://8x8.vc/vpaas-magic-cookie-542a9e9086f04056a2dcc423064ecf79/FocusHomeTuition" placeholder="https://..." required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="schedule-btn" id="scheduleBtn">Schedule Lesson</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.querySelector('#scheduleLessonModal form').addEventListener('submit', function() {
    const btn = document.getElementById('scheduleBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Scheduling...';
});

// Edit Lesson Functions
function editLesson(id) {
    fetch('/admin/live-lessons/' + id + '/edit')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const lesson = data.lesson;
                document.getElementById('editLessonId').value = lesson.id;
                document.getElementById('editTitle').value = lesson.title;
                document.getElementById('editSubject').value = lesson.subject;
                document.getElementById('editClassLevel').value = lesson.class_level;
                
                // Format datetime for input
                const scheduledAt = new Date(lesson.scheduled_at);
                const formattedDate = scheduledAt.toISOString().slice(0, 16);
                document.getElementById('editScheduledAt').value = formattedDate;
                
                document.getElementById('editMeetingLink').value = lesson.meeting_link;
                document.getElementById('editDuration').value = lesson.duration;
                document.getElementById('editStatus').value = lesson.status;
                
                // Set form action URL
                document.getElementById('editLessonForm').action = '/admin/live-lessons/' + lesson.id;
                
                const editModal = new bootstrap.Modal(document.getElementById('editLessonModal'));
                editModal.show();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to load lesson data');
        });
}

document.querySelector('#editLessonModal form').addEventListener('submit', function() {
   const btn = document.getElementById('editLessonBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
});
</script>
            </form>
        </div>
    </div>
</div>

<!-- Edit Lesson Modal -->
<div class="modal fade" id="editLessonModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white;">
                <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Live Lesson</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="POST" id="editLessonForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <input type="hidden" id="editLessonId" name="id">
                    @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    <div class="mb-3">
                        <label class="form-label">Lesson Title</label>
                        <input type="text" class="form-control" id="editTitle" name="title" placeholder="e.g., Algebra Fundamentals" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subject</label>
                        <select class="form-select" id="editSubject" name="subject" required>
                            <option value="">Select Subject</option>
                            <option value="Mathematics">Mathematics</option>
                            <option value="English Language">English Language</option>
                            <option value="Science">Science</option>
                            <option value="Social Studies">Social Studies</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Class Level</label>
                        <select class="form-select" id="editClassLevel" name="class_level" required>
                            <option value="">Select Class Level</option>
                            <optgroup label="Primary School">
                                <option value="Primary 1">Primary 1</option>
                                <option value="Primary 2">Primary 2</option>
                                <option value="Primary 3">Primary 3</option>
                                <option value="Primary 4">Primary 4</option>
                                <option value="Primary 5">Primary 5</option>
                                <option value="Primary 6">Primary 6</option>
                            </optgroup>
                            <optgroup label="Junior High School">
                                <option value="JHS 1">JHS 1</option>
                                <option value="JHS 2">JHS 2</option>
                                <option value="JHS 3">JHS 3</option>
                            </optgroup>
                            <optgroup label="Senior High School">
                                <option value="SHS 1">SHS 1</option>
                                <option value="SHS 2">SHS 2</option>
                                <option value="SHS 3">SHS 3</option>
                            </optgroup>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date & Time</label>
                        <input type="datetime-local" class="form-control" id="editScheduledAt" name="scheduled_at" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Meeting Link</label>
                        <input type="url" class="form-control" id="editMeetingLink" name="meeting_link" placeholder="https://..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Duration (minutes)</label>
                        <input type="number" class="form-control" id="editDuration" name="duration" min="15" max="180" value="60">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" id="editStatus" name="status">
                            <option value="scheduled">Scheduled</option>
                            <option value="live">Live</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="schedule-btn" id="editLessonBtn">Update Lesson</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Join Class Modal -->
<div class="modal fade" id="joinClassModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #e74c3c, #c0392b); color: white;">
                <h5 class="modal-title"><i class="fas fa-video me-2"></i>Live Classroom</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <!-- Jitsi 8x8 Video Embed -->
                <div id="jaas-container" style="height: 500px;"></div>
            </div>
            <div class="modal-footer">
                <span class="text-muted"><i class="fas fa-users me-1"></i> <span id="participant-count">8</span> students connected</span>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script src='https://8x8.vc/vpaas-magic-cookie-542a9e9086f04056a2dcc423064ecf79/external_api.js' async></script>
<script type="text/javascript">
    let jitsiApi = null;
    
    document.getElementById('joinClassModal').addEventListener('shown.bs.modal', () => {
        if (!jitsiApi) {
            jitsiApi = new JitsiMeetExternalAPI("8x8.vc", {
                roomName: "vpaas-magic-cookie-542a9e9086f04056a2dcc423064ecf79/FocusHomeTuition",
                parentNode: document.querySelector('#jaas-container'),
                width: '100%',
                height: 500,
                configOverwrite: {
                    startWithAudioMuted: false,
                    startWithVideoMuted: false,
                    prejoinPageEnabled: false
                },
                interfaceConfigOverwrite: {
                    SHOW_JITSIWATERMARK: false,
                    SHOW_WATERMARK_FOR_GUESTS: false,
                    DEFAULT_BACKGROUND: '#2c3e50'
                }
            });
            
            // Listen for participant changes
            jitsiApi.addEventListener('participantJoined', () => {
                updateParticipantCount();
            });
            
            jitsiApi.addEventListener('participantLeft', () => {
                updateParticipantCount();
            });
        }
    });
    
    function updateParticipantCount() {
        if (jitsiApi) {
            const count = jitsiApi.getNumberOfParticipants();
            document.getElementById('participant-count').textContent = count;
        }
    }
    
    document.getElementById('joinClassModal').addEventListener('hidden.bs.modal', () => {
        if (jitsiApi) {
            jitsiApi.dispose();
            jitsiApi = null;
        }
    });
</script>
@endsection
@endsection
