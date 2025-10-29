@extends('layouts.app')

@section('title', 'My Documents')

@section('content')
<x-breadcrumb :items="[['label' => 'Documents', 'icon' => 'file-earmark-text']]" />

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-0"><i class="bi bi-file-earmark-text"></i> My Documents</h2>
                <p class="text-muted">Upload and manage your employment documents</p>
            </div>
        </div>
    </div>
</div>

<!-- Document Upload Sections -->
<div class="row">
    @php
        $documentTypes = [
            'aadhaar' => ['name' => 'Aadhaar Card', 'icon' => 'bi-person-vcard', 'color' => 'primary', 'description' => 'Upload your Aadhaar card (both sides)'],
            'pan' => ['name' => 'PAN Card', 'icon' => 'bi-credit-card-2-front', 'color' => 'success', 'description' => 'Upload your PAN card'],
            'tenth' => ['name' => '10th Certificate', 'icon' => 'bi-mortarboard', 'color' => 'info', 'description' => 'Upload your 10th standard certificate'],
            'inter' => ['name' => 'Intermediate/12th', 'icon' => 'bi-book', 'color' => 'warning', 'description' => 'Upload your 12th/Intermediate certificate'],
            'degree' => ['name' => 'Degree Certificate', 'icon' => 'bi-award', 'color' => 'danger', 'description' => 'Upload your graduation degree'],
            'pf_number' => ['name' => 'PF Number', 'icon' => 'bi-shield-check', 'color' => 'secondary', 'description' => 'Upload PF number document'],
            'uan' => ['name' => 'UAN', 'icon' => 'bi-card-list', 'color' => 'dark', 'description' => 'Upload UAN (Universal Account Number)'],
            'offer_letter' => ['name' => 'Offer Letter', 'icon' => 'bi-envelope-paper', 'color' => 'primary', 'description' => 'Upload your offer letter'],
            'other' => ['name' => 'Other Documents', 'icon' => 'bi-files', 'color' => 'secondary', 'description' => 'Upload any other relevant documents'],
        ];
        
        $userDocuments = $documents->groupBy('document_type');
    @endphp

    @foreach($documentTypes as $type => $info)
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100 border-{{ $info['color'] }}">
            <div class="card-header bg-{{ $info['color'] }} text-white">
                <h6 class="mb-0">
                    <i class="{{ $info['icon'] }}"></i> {{ $info['name'] }}
                </h6>
            </div>
            <div class="card-body">
                <p class="text-muted small mb-3">{{ $info['description'] }}</p>
                
                @if(isset($userDocuments[$type]) && $userDocuments[$type]->count() > 0)
                    <!-- Show uploaded documents -->
                    @foreach($userDocuments[$type] as $document)
                    <div class="alert alert-success alert-sm mb-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <i class="bi bi-check-circle"></i>
                                <strong>{{ $document->document_name }}</strong>
                                <br>
                                <small class="text-muted">Uploaded: {{ $document->upload_date->format('d M Y') }}</small>
                            </div>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('documents.download', $document) }}" class="btn btn-outline-primary btn-sm" title="Download">
                                    <i class="bi bi-download"></i>
                                </a>
                                <form action="{{ route('documents.destroy', $document) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this document?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                    <!-- Upload form -->
                    <div class="alert alert-light border">
                        <i class="bi bi-cloud-upload"></i> <small>No document uploaded yet</small>
                    </div>
                @endif

                <!-- Upload Button -->
                <button type="button" class="btn btn-{{ $info['color'] }} btn-sm w-100" data-bs-toggle="modal" data-bs-target="#uploadModal{{ $type }}">
                    <i class="bi bi-upload"></i> Upload {{ $info['name'] }}
                </button>
            </div>
        </div>
    </div>

    <!-- Upload Modal for each document type -->
    <div class="modal fade" id="uploadModal{{ $type }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('documents.upload') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header bg-{{ $info['color'] }} text-white">
                        <h5 class="modal-title"><i class="{{ $info['icon'] }}"></i> Upload {{ $info['name'] }}</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="document_type" value="{{ $type }}">
                        
                        <div class="mb-3">
                            <label class="form-label">Document Name <span class="text-danger">*</span></label>
                            <input type="text" name="document_name" class="form-control" placeholder="e.g., My {{ $info['name'] }}" required>
                            <small class="text-muted">Give a recognizable name to this document</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Select File <span class="text-danger">*</span></label>
                            <input type="file" name="file" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" required>
                            <small class="text-muted">Supported formats: PDF, JPG, PNG, DOC, DOCX (Max: 10MB)</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Notes (Optional)</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="Any additional notes about this document"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-{{ $info['color'] }}">
                            <i class="bi bi-upload"></i> Upload Document
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Document Guidelines -->
<div class="card mt-4">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0"><i class="bi bi-info-circle"></i> Document Upload Guidelines</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h6 class="text-primary">Required Documents</h6>
                <ul class="mb-3">
                    <li>Aadhaar Card (Mandatory)</li>
                    <li>PAN Card (Mandatory)</li>
                    <li>Educational Certificates (10th, 12th, Degree)</li>
                    <li>Offer Letter</li>
                </ul>
            </div>
            <div class="col-md-6">
                <h6 class="text-success">File Requirements</h6>
                <ul class="mb-0">
                    <li>File Format: PDF, JPG, PNG, DOC, DOCX</li>
                    <li>Maximum Size: 10 MB per file</li>
                    <li>Clear and readable scans/photos</li>
                    <li>All corners visible (for cards)</li>
                </ul>
            </div>
        </div>
        <div class="alert alert-warning mt-3 mb-0">
            <i class="bi bi-exclamation-triangle"></i> <strong>Important:</strong> Please ensure all documents are genuine and clearly readable. Blurred or fake documents will lead to termination of employment.
        </div>
    </div>
</div>
@endsection
