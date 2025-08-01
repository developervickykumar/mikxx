@extends('layouts.master')

@section('title') Posts @endsection

@section('css')
<!-- DataTables CSS -->
<link href="{{ URL::asset('build/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet"
    type="text/css" />
<link href="{{ URL::asset('build/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css') }}" rel="stylesheet"
    type="text/css" />
<link href="{{ URL::asset('build/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}"
    rel="stylesheet" type="text/css" />
<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">

<style>
.card {
    border: 1px dotted rgb(248, 240, 240);
    border-radius: 10px;
}

.font-size-card {
    font-size: 11px;
}

.nav-pills .nav-link {
    width: 6rem;
    text-align: start;
    padding: 5px;
}

.nav-link.active {
    background-color: #ffffff !important;
    color: rgb(0, 0, 0) !important;
}

.nav-link.active .icon-outer {
    background: #5156be;
    color: white;
}

.card-content {
    display: none;
}

.card-content.active {
    display: block;
}

.font-size-card {
    font-size: 11px;
}
</style>
@endsection

@section('content')

<style>
.nav-link {
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.nav-link.active {
    background-color: #e8f0ff;
    font-weight: 600;
}

.nav-pills .nav-link {
    border-radius: 0;
    color: rgb(63, 64, 68) !important;
}

.nav-pills .nav-link.active,
.nav-pills .show>.nav-link {
    background-color: #fff !important;
    font-weight: 600;
    color: #5156be !important;
}

.nav-link i {
    font-size: 20px !important;
    line-height: 1 !important;
    height: 28px;
}

.nav-link div {
    font-size: 12px;
    line-height: 1.2;
    max-height: 40px;
}
</style>


<style>
:root {
    --primary-color: #3b82f6;
    --primary-hover: #2563eb;
    --text-primary: #1f2937;
    --text-secondary: #6b7280;
    --bg-primary: #ffffff;
    --bg-secondary: #f9fafb;
    --bg-blue-50: #eff6ff;
    --border-color: #e5e7eb;
    --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.05);
    --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Inter', sans-serif;
}

body {
    background: var(--bg-secondary);
    min-height: 100vh;
}

.create-post-container {
    max-width: 680px;
    margin: 0 auto;
    padding: 1rem;
}

.post-form {
    background: var(--bg-primary);
    border-radius: 0.75rem;
    box-shadow: var(--shadow-md);
    padding: 1.5rem;
}

/* Post Type Selection */
.post-type-selector {
    display: flex;
    gap: 1rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid var(--border-color);
    margin-bottom: 1rem;
}

.post-type-button {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.375rem;
    padding: 0.75rem;
    background: transparent;
    border: none;
    border-radius: 0.5rem;
    color: var(--text-secondary);
    cursor: pointer;
    transition: all 0.2s;
    min-width: 80px;
}

.post-type-button:hover {
    background: var(--bg-blue-50);
    color: var(--primary-color);
}

.post-type-button.active {
    color: var(--primary-color);
}

.post-type-button .material-icons-outlined {
    font-size: 24px;
}

.post-type-button .type-label {
    font-size: 0.75rem;
    font-weight: 500;
}

/* Core Tools Section */
.core-tools {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.tool-row {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
}

.tool-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.5rem 0.75rem;
    background: var(--bg-primary);
    border-radius: 9999px;
    font-size: 0.75rem;
    color: var(--text-secondary);
    cursor: pointer;
    transition: all 0.2s;
}

.tool-chip:hover {
    background: var(--bg-blue-50);
    color: var(--primary-color);
}

.tool-chip .material-icons-outlined {
    font-size: 16px;
}

.tool-chip.active {
    background: var(--bg-blue-50);
    color: var(--primary-color);
}

/* More Tools Button */
.more-tools-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.375rem;
    padding: 0.5rem 0.75rem;
    background: var(--bg-primary);
    border: none;
    border-radius: 0.375rem;
    font-size: 0.75rem;
    color: var(--text-secondary);
    cursor: pointer;
    transition: all 0.2s;
}

.more-tools-button:hover {
    background: var(--bg-blue-50);
    color: var(--primary-color);
}

/* Modal Styles */
.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    z-index: 1000;
    align-items: center;
    justify-content: center;
}

.modal.active {
    display: flex;
}

.modal-content {
    background: var(--bg-primary);
    border-radius: 0.75rem;
    width: 90%;
    max-width: 600px;
    max-height: 90vh;
    overflow-y: auto;
    position: relative;
}

.modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 1.5rem;
    border-bottom: 1px solid var(--border-color);
}

.modal-title {
    font-size: 1rem;
    font-weight: 600;
    color: var(--text-primary);
}

.close-button {
    background: none;
    border: none;
    color: var(--text-secondary);
    cursor: pointer;
    padding: 0.5rem;
    border-radius: 0.375rem;
    transition: all 0.2s;
}

.close-button:hover {
    background: var(--bg-secondary);
    color: var(--text-primary);
}

.modal-body {
    padding: 1.5rem;
}

.tool-section {
    margin-bottom: 2rem;
}

.tool-section:last-child {
    margin-bottom: 0;
}

.section-title {
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.tools-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 0.75rem;
}

.tool-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem;
    background: var(--bg-secondary);
    border-radius: 0.5rem;
    cursor: pointer;
    transition: all 0.2s;
}

.tool-item:hover {
    background: var(--bg-blue-50);
}

.tool-item .material-icons-outlined {
    font-size: 20px;
    color: var(--text-secondary);
}

.tool-label {
    font-size: 0.75rem;
    color: var(--text-secondary);
}

.tool-item.active {
    background: var(--bg-blue-50);
}

.tool-item.active .material-icons-outlined,
.tool-item.active .tool-label {
    color: var(--primary-color);
}

.modal-footer {
    padding: 1rem 1.5rem;
    border-top: 1px solid var(--border-color);
    display: flex;
    justify-content: flex-end;
    gap: 0.75rem;
}

.modal-button {
    padding: 0.5rem 1rem;
    border-radius: 0.375rem;
    font-size: 0.875rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s;
}

.modal-button.primary {
    background: var(--primary-color);
    color: white;
    border: none;
}

.modal-button.primary:hover {
    background: var(--primary-hover);
}

.modal-button.secondary {
    background: var(--bg-secondary);
    color: var(--text-primary);
    border: 1px solid var(--border-color);
}

.modal-button.secondary:hover {
    background: var(--bg-blue-50);
}

/* Form Controls */
.form-control {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 1px solid var(--border-color);
    border-radius: 0.5rem;
    font-size: 0.875rem;
    color: var(--text-primary);
    background: var(--bg-primary);
    transition: all 0.2s;
}

.form-control:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px var(--bg-blue-50);
}

.form-group {
    margin-bottom: 1rem;
}

.form-group:last-child {
    margin-bottom: 0;
}

.form-label {
    display: block;
    font-size: 0.75rem;
    font-weight: 500;
    color: var(--text-secondary);
    margin-bottom: 0.375rem;
}

select.form-control {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%236B7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 0.75rem center;
    background-size: 1rem;
    padding-right: 2.5rem;
}

.form-row {
    display: flex;
    gap: 1rem;
    margin-bottom: 1rem;
}

.form-row .form-group {
    flex: 1;
    margin-bottom: 0;
}

@media (max-width: 640px) {
    .form-row {
        flex-direction: column;
        gap: 0.75rem;
    }
}

/* Upload Area */
.upload-area {
    border: 2px dashed var(--border-color);
    border-radius: 0.5rem;
    padding: 2rem;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s;
    background: var(--bg-secondary);
    margin-bottom: 1rem;
}

.upload-area:hover {
    border-color: var(--primary-color);
    background: var(--bg-blue-50);
}

.preview-box {
    width: 100%;
    height: 240px;
    background: var(--bg-secondary);
    border-radius: 0.5rem;
    overflow: hidden;
    box-shadow: var(--shadow-sm);
}

.preview-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Tag Input */
.tag-input-container {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    transition: all 0.2s;
}

.tag-pill {
    display: inline-flex;
    align-items: center;
    padding: 0.375rem 0.75rem;
    background: var(--bg-blue-50);
    border-radius: 9999px;
    font-size: 0.75rem;
    color: var(--primary-color);
    gap: 0.375rem;
}

.tag-pill .material-icons-outlined {
    cursor: pointer;
    opacity: 0.7;
    transition: opacity 0.2s;
}

.tag-pill .material-icons-outlined:hover {
    opacity: 1;
}

.tag-input {
    flex: 1;
    min-width: 120px;
    border: none;
    outline: none;
    font-size: 0.875rem;
    color: var(--text-primary);
    background: transparent;
    padding: 0.375rem 0;
}

.tag-input::placeholder {
    color: var(--text-secondary);
}

/* Responsive Styles */
@media (max-width: 640px) {
    .create-post-container {
        padding: 0.5rem;
    }

    .post-form {
        padding: 1rem;
    }

    .modal-content {
        width: 100%;
        height: 100%;
        max-height: 100%;
        border-radius: 0;
    }

    .tool-row {
        flex-direction: column;
    }

    .tool-chip {
        width: 100%;
    }
}

.preview-button {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.25rem;
    background: transparent;
    color: var(--text-secondary);
    border: none;
    font-size: 0.875rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s;
}

.preview-button:hover {
    color: var(--text-primary);
}

.preview-button .material-icons-outlined {
    font-size: 18px;
}

.left-buttons {
    display: flex;
    align-items: center;
    gap: 1.5rem;
}

.add-fields-button {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    background: transparent;
    color: var(--text-secondary);
    border: none;
    font-size: 0.875rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s;
    padding: 0;
}

.add-fields-button:hover {
    color: var(--text-primary);
}

.add-fields-button .material-icons-outlined {
    font-size: 18px;
}

.cta-button {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.25rem;
    background: #000000;
    color: white;
    border: none;
    border-radius: 0.5rem;
    font-size: 0.875rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s;
}

.cta-button:hover {
    background: #333333;
}

.cta-button .material-icons-outlined {
    font-size: 18px;
}

.submit-button {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.25rem;
    background: var(--primary-color);
    color: white;
    border: none;
    border-radius: 0.5rem;
    font-size: 0.875rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s;
}

.submit-button:hover {
    background: var(--primary-hover);
}

.submit-button .material-icons-outlined {
    font-size: 18px;
}

.action-buttons {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 0.75rem;
    margin-top: 1rem;
}

.right-buttons {
    display: flex;
    gap: 0.75rem;
}

@media (max-width: 640px) {
    .action-buttons {
        flex-direction: column;
        align-items: stretch;
    }

    .left-buttons {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.75rem;
    }

    .right-buttons {
        flex-direction: column;
    }

    .preview-button,
    .cta-button,
    .submit-button {
        width: 100%;
    }
}

.category-buttons {
    display: flex;
    gap: 0.75rem;
    overflow-x: auto;
    padding-bottom: 0.25rem;
}

.category-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    background: var(--bg-primary);
    border: none;
    border-radius: 0.375rem;
    color: var(--text-secondary);
    cursor: pointer;
    transition: all 0.2s;
    position: relative;
}

.category-button:hover {
    background: var(--bg-blue-50);
    color: var(--primary-color);
}

.category-button .material-icons-outlined {
    font-size: 20px;
}

.category-button::after {
    content: attr(data-tooltip);
    position: absolute;
    bottom: -25px;
    left: 50%;
    transform: translateX(-50%);
    padding: 4px 8px;
    background: rgba(0, 0, 0, 0.8);
    color: white;
    font-size: 0.75rem;
    border-radius: 4px;
    white-space: nowrap;
    opacity: 0;
    visibility: hidden;
    transition: all 0.2s;
}

.category-button:hover::after {
    opacity: 1;
    visibility: visible;
}

@media (max-width: 640px) {
    .category-buttons {
        gap: 0.5rem;
    }

    .category-button {
        width: 36px;
        height: 36px;
    }
}
</style>


<style>
:root {
    --primary-color: #6841b7;
    --primary-hover: #5a35a0;
    --text-primary: #1f2937;
    --text-secondary: #6b7280;
    --bg-primary: #ffffff;
    --bg-secondary: #f9fafb;
    --border-color: #e5e7eb;
    --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.05);
    --radius-sm: 0.375rem;
    --radius-md: 0.5rem;
    --radius-full: 9999px;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Inter', sans-serif;
}

body {
    background-color: var(--bg-secondary);
    color: var(--text-primary);
    line-height: 1.5;
}

/* Header Styles */
.header {
    position: sticky;
    top: 0;
    background: var(--bg-primary);
    padding: 0.75rem;
    box-shadow: var(--shadow-sm);
    z-index: 50;
}

.header-content {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.logo {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--primary-color);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.logo .material-icons-outlined {
    font-size: 1.5rem;
}

.search-bar {
    flex: 1;
    max-width: 400px;
    margin: 0 2rem;
    position: relative;
}

.search-bar input {
    width: 100%;
    padding: 0.75rem 1rem 0.75rem 2.75rem;
    border: 1px solid var(--border-color);
    border-radius: var(--radius-full);
    background: var(--bg-secondary);
    font-size: 0.875rem;
    transition: all 0.2s;
}

.search-bar input::placeholder {
    color: var(--text-secondary);
    font-size: 0.75rem;
}

.search-bar input:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(104, 65, 183, 0.1);
}

.search-icon {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: var(--primary-color);
    font-size: 1.25rem;
}

.header-icons {
    display: flex;
    gap: 0.75rem;
}

.icon-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: var(--radius-full);
    background: var(--bg-secondary);
    cursor: pointer;
    border: none;
    transition: all 0.2s;
    color: var(--text-secondary);
}

.icon-btn:hover {
    background: var(--primary-color);
    color: white;
}

.icon-btn .material-icons-outlined {
    font-size: 1.25rem;
}

/* Main Layout */
.main-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 1rem;
    display: grid;
    grid-template-columns: 240px 1fr 300px;
    gap: 1rem;
}

/* Sidebar Styles */
.sidebar {
    background: var(--bg-primary);
    border-radius: var(--radius-md);
    padding: 0.75rem;
    height: fit-content;
    box-shadow: var(--shadow-sm);
}

.nav-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    border-radius: var(--radius-full);
    cursor: pointer;
    transition: all 0.2s;
    font-size: 0.875rem;
    text-decoration: none;
    color: var(--text-primary);
    margin-bottom: 0.5rem;
}

.nav-item:hover {
    background: var(--bg-secondary);
    color: var(--primary-color);
}

.nav-item.active {
    background: var(--primary-color);
    color: white;
}

.nav-item .material-icons-outlined {
    font-size: 1.25rem;
}

/* Posts Container */
.post-container {
    background: var(--bg-primary);
    border-radius: var(--radius-md);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
    transition: all 0.2s;
    margin-bottom: 1rem;
    border: 1px solid var(--border-color);
}

.post-container:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-sm);
}

.post-header {
    padding: 1rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid var(--border-color);
}

.user-info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.user-avatar {
    width: 40px;
    height: 40px;
    border-radius: var(--radius-full);
    object-fit: cover;
    border: 2px solid var(--primary-color);
}

.username {
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--primary-color);
}

.timestamp {
    font-size: 0.75rem;
    color: var(--text-secondary);
}

.post-content {
    padding: 0.75rem;
}

.post-image {
    width: 100%;
    height: 300px;
    object-fit: cover;
    border-radius: var(--radius-sm);
    margin-bottom: 0.75rem;
}

.post-caption {
    font-size: 0.75rem;
    margin-bottom: 0.75rem;
    line-height: 1.6;
}

.post-actions {
    display: flex;
    gap: 1rem;
    padding: 0.75rem 1rem;
    border-top: 1px solid var(--border-color);
}

.action-btn {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    border: none;
    background: var(--bg-secondary);
    cursor: pointer;
    color: var(--text-secondary);
    font-size: 0.875rem;
    transition: all 0.2s;
    border-radius: var(--radius-full);
}

.action-btn:hover {
    background: var(--primary-color);
    color: white;
}

.action-btn .material-icons-outlined {
    font-size: 1.25rem;
}

.action-count {
    font-size: 0.688rem;
}

.gift-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    font-size: 0.875rem;
    border-radius: var(--radius-full);
    background: var(--primary-color);
    color: white;
    border: none;
    cursor: pointer;
    transition: all 0.2s;
}

.gift-btn:hover {
    background: var(--primary-hover);
    transform: translateY(-1px);
}

.gift-btn .material-icons-outlined {
    font-size: 1.25rem;
}

/* Post Tools Bar */
.post-tools {
    padding: 0.75rem;
    overflow-x: auto;
    white-space: nowrap;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
}

.post-tools::-webkit-scrollbar {
    display: none;
}

.tools-list {
    display: flex;
    gap: 0.75rem;
    padding: 0.5rem 0;
}

.tool-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: var(--bg-secondary);
    border-radius: var(--radius-full);
    cursor: pointer;
    transition: all 0.2s;
    font-size: 0.875rem;
    color: var(--text-secondary);
}

.tool-item:hover {
    background: var(--primary-color);
    color: white;
}

.tool-item .material-icons-outlined {
    font-size: 1.25rem;
}

/* Right Sidebar Styles */
.suggestions {
    background: var(--bg-primary);
    border-radius: var(--radius-md);
    padding: 0.75rem;
    box-shadow: var(--shadow-sm);
}

.suggestion-card {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.5rem 0;
}

.suggestion-card:not(:last-child) {
    border-bottom: 1px solid var(--border-color);
}

.follow-btn {
    margin-left: auto;
    padding: 0.5rem 1rem;
    border-radius: var(--radius-full);
    background: var(--primary-color);
    color: white;
    border: none;
    font-size: 0.875rem;
    cursor: pointer;
    transition: all 0.2s;
}

.follow-btn:hover {
    background: var(--primary-hover);
    transform: translateY(-1px);
}

.hashtags {
    margin-top: 1rem;
}

.hashtag {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    color: var(--primary-color);
    text-decoration: none;
    transition: all 0.2s;
    border-radius: var(--radius-full);
    font-size: 0.875rem;
    background: var(--bg-secondary);
    margin: 0.25rem;
}

.hashtag:hover {
    background: var(--primary-color);
    color: white;
}

.hashtag .material-icons-outlined {
    font-size: 1rem;
}

/* Mobile Styles */
@media (max-width: 1024px) {
    .main-container {
        grid-template-columns: 1fr;
    }

    .sidebar {
        display: none;
    }

    .create-post-btn {
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        background: var(--primary-color);
        color: white;
        width: 48px;
        height: 48px;
        border-radius: var(--radius-full);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: var(--shadow-sm);
        cursor: pointer;
        border: none;
        z-index: 40;
        transition: all 0.2s;
    }

    .create-post-btn:hover {
        background: var(--primary-hover);
        transform: translateY(-2px);
    }

    .create-post-btn .material-icons-outlined {
        font-size: 1.5rem;
    }
}

@media (max-width: 640px) {
    .search-bar {
        display: none;
    }

    .header-content {
        justify-content: space-between;
    }

    .main-container {
        padding: 0.5rem;
    }

    .post-container {
        border-radius: 0;
    }

    .post-image {
        height: 300px;
    }
}

.nav-divider {
    height: 1px;
    background: var(--border-color);
    margin: 0.75rem 0;
}

.nav-section-title {
    font-size: 0.688rem;
    color: var(--text-secondary);
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 0.5rem;
}
</style>

<div class="row">
    <div class="col-xl-7">
        <div class="card-body">
            <!-- Primary Tabs -->
            <ul class="nav nav-tabs nav-tabs-custom nav-justified mb-3" role="tablist">
                @foreach ($primaryTabs as $primaryTab)
                <li class="nav-item">
                    <a class="nav-link {{ $loop->first ? 'active' : '' }}" data-bs-toggle="tab"
                        href="#tab-{{ $primaryTab->id }}" role="tab">
                        <span class="d-block d-sm-none"><i class="fas fa-home"></i></span>
                        <span class="d-none d-sm-block">{{ $primaryTab->name }}</span>
                    </a>
                </li>
                @endforeach
            </ul>

            <!-- Primary Tab Content -->
            <div class="tab-content p-3 text-muted">
                @foreach ($primaryTabs as $index => $group)
                <div class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}" id="tab-{{ $group->id }}"
                    role="tabpanel">

                    @php $children = $group->children ?? []; @endphp

                    @if(count($children))
                    <!-- Child Tabs as Styled Horizontal Pills -->
                    <div class="nav nav-pills d-flex flex-nowrap overflow-x-auto overflow-y-hidden mb-4"
                        style="scrollbar-width: none;" role="tablist">
                        @foreach($children as $cIndex => $child)
                        <div class="nav-item me-2">
                            <div class="nav-link text-center p-2 d-flex flex-column align-items-center justify-content-start
                                        {{ $cIndex === 0 ? 'active' : 'border-transparent' }}"
                                id="child-tab-{{ $child->id }}-tab" data-bs-toggle="pill"
                                data-bs-target="#child-tab-{{ $child->id }}" role="tab"
                                aria-controls="child-tab-{{ $child->id }}"
                                aria-selected="{{ $cIndex === 0 ? 'true' : 'false' }}"
                                style="height: 85px; transition: all 0.3s ease; min-width:fit-content">

                                <div class="border-2 border rounded-circle p-2 icon-outer">
                                    <i class="{{ $child->icon ?? 'mdi mdi-folder' }}"
                                        style="font-size: 24px; line-height: 1;"></i>
                                </div>
                                <div class="mt-1" style="">{{ $child->name }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="d-flex gap-2 mb-3 align-items-center">

                        <div class="d-flex align-items-center justify-content-center border rounded-pill p-2"
                            style="cursor: pointer; min-width: 120px;">
                            <i class="fas fa-sort"></i>
                            <span class="px-2">Sort</span>
                        </div>


                        <div class="d-flex align-items-center justify-content-center border rounded-pill p-2"
                            style="cursor: pointer; min-width: 120px;">
                            <i class="fas fa-filter"></i>
                            <span class="px-2">Filter</span>
                        </div>

                        <div class="d-flex align-items-center justify-content-center border rounded-pill p-2"
                            style="cursor: pointer; min-width: 120px;">
                            <i class="fas fa-search"></i>
                            <span class="px-2">Search</span>
                        </div>

                        <div class="d-flex align-items-center justify-content-center border rounded-pill p-2"
                            style="cursor: pointer; min-width: 120px;">
                            <i class="fas fa-plus"></i>
                            <span class="px-2" id="add-new-post">Add New</span>
                        </div>


                    </div>

                    <!-- Child Tab Content -->
                    <div class="tab-content d-none">
                        @foreach($children as $cIndex => $child)


                        <div class="tab-pane fade {{ $cIndex === 0 ? 'show active' : '' }}"
                            id="child-tab-{{ $child->id }}" role="tabpanel">
                            <div class="card">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <!-- <i class="{{ $child->icon ?? 'mdi mdi-file' }}"></i> -->
                                        @php  $descendantsList = $descendants[$child->id] ?? collect();   @endphp

                                        <div class="fw-medium ms-2">
                                            <!-- <strong>{{ $child->name }}</strong> -->
                                            @if($descendantsList->count())
                                            <ul class="list-unstyled mt-2 ms-3">
                                                @foreach($descendantsList as $descendant)

                                                <li>
                                                    <a href="{{ route('tab.form', ['parent_id' => $descendant->id]) }}">
                                                        {{ $descendant->name }}
                                                    </a>
                                                </li>
                                                @endforeach
                                            </ul>
                                            @else
                                            <div class="text-muted">No subcategories</div>
                                            @endif


                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="text-muted mt-2">No child tabs found for this group.</p>
                    @endif
                </div>
                @endforeach
            </div>
        </div>


        <div class="create-post-container d-none">
            <form class="post-form">
                <!-- Post Type Selection -->
                <div class="post-type-selector">
                    <button type="button" class="post-type-button active">
                        <span class="material-icons-outlined">article</span>
                        <span class="type-label">Text</span>
                    </button>
                    <button type="button" class="post-type-button">
                        <span class="material-icons-outlined">image</span>
                        <span class="type-label">Image</span>
                    </button>
                    <button type="button" class="post-type-button">
                        <span class="material-icons-outlined">videocam</span>
                        <span class="type-label">Video</span>
                    </button>
                    <button type="button" class="post-type-button">
                        <span class="material-icons-outlined">music_note</span>
                        <span class="type-label">Music</span>
                    </button>
                    <button type="button" class="post-type-button">
                        <span class="material-icons-outlined">link</span>
                        <span class="type-label">Link</span>
                    </button>
                    <button type="button" class="post-type-button">
                        <span class="material-icons-outlined">poll</span>
                        <span class="type-label">Poll</span>
                    </button>
                </div>

                <!-- Post Details -->
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Category</label>
                        <select class="form-control">
                            <option value="">Select a category</option>
                            <option value="education" selected>Education</option>
                            <option value="technology">Technology</option>
                            <option value="lifestyle">Lifestyle</option>
                            <option value="business">Business</option>
                            <option value="entertainment">Entertainment</option>
                            <option value="sports">Sports</option>
                            <option value="health">Health & Wellness</option>
                            <option value="travel">Travel</option>
                            <option value="food">Food & Cooking</option>
                            <option value="art">Art & Design</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control" placeholder="Enter post title" value="Match the Texts">
                    </div>
                </div>

                <!-- Post Content -->
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" placeholder="What's on your mind?" rows="4"></textarea>
                </div>

                <!-- Tag Input -->
                <div class="tag-input-container"
                    style="margin-top: 0.75rem; border: none; background: transparent; padding: 0;">
                    <div class="tag-pill">
                        #food
                        <span class="material-icons-outlined" style="font-size: 16px;">close</span>
                    </div>
                    <div class="tag-pill">
                        #art
                        <span class="material-icons-outlined" style="font-size: 16px;">close</span>
                    </div>
                    <input type="text" class="tag-input" placeholder="Add tags...">
                </div>

                <!-- Core Tools -->
                <div class="core-tools"
                    style="margin-top: 1rem; padding: 0.75rem; background: var(--bg-secondary); border-radius: 0.5rem;">
                    <div class="category-buttons" style="margin-top: 0; display: flex; gap: 0.5rem;">
                        <button type="button" class="category-button" data-category="enhancers"
                            data-tooltip="Enhancers">
                            <span class="material-icons-outlined">build</span>
                        </button>
                        <button type="button" class="category-button" data-category="time" data-tooltip="Time">
                            <span class="material-icons-outlined">schedule</span>
                        </button>
                        <button type="button" class="category-button" data-category="engagement"
                            data-tooltip="Engagement">
                            <span class="material-icons-outlined">trending_up</span>
                        </button>
                        <button type="button" class="category-button" data-category="others" data-tooltip="Others">
                            <span class="material-icons-outlined">more_horiz</span>
                        </button>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    <div class="left-buttons">
                        <button type="button" class="preview-button">
                            <span class="material-icons-outlined">visibility</span>
                            Preview
                        </button>
                        <button type="button" class="add-fields-button">
                            <span class="material-icons-outlined">add_circle_outline</span>
                            Add Fields
                        </button>
                    </div>
                    <div class="right-buttons">
                        <button type="button" class="cta-button">
                            <span class="material-icons-outlined">campaign</span>
                            Add CTA
                        </button>
                        <button type="submit" class="submit-button">
                            <span class="material-icons-outlined">arrow_forward</span>
                            Next Step
                        </button>
                    </div>
                </div>
            </form>
        </div>


        <div class="post-container">
            <div class="post-header">
                <div class="user-info">
                    <img src="https://i.pravatar.cc/40?img=1" alt="User Avatar" class="user-avatar">
                    <div>
                        <div class="username">John Doe</div>
                        <div class="timestamp">2 hours ago</div>
                    </div>
                </div>
                <button class="icon-btn">
                    <span class="material-icons-outlined">more_horiz</span>
                </button>
            </div>
            <div class="post-content">
                <img src="https://picsum.photos/800/400?random=1" alt="Post Image" class="post-image">
                <p class="post-caption">Beautiful sunset at the beach! 🌅 #Nature #Photography</p>
            </div>
            <div class="post-actions">
                <button class="action-btn">
                    <span class="material-icons-outlined">favorite</span>
                    <span class="action-count">1.2k</span>
                </button>
                <button class="action-btn">
                    <span class="material-icons-outlined">chat_bubble</span>
                    <span class="action-count">89</span>
                </button>
                <button class="action-btn">
                    <span class="material-icons-outlined">share</span>
                    <span class="action-count">Share</span>
                </button>
                <button class="action-btn">
                    <span class="material-icons-outlined">bookmark</span>
                    <span class="action-count">Save</span>
                </button>
                <button type="button" class="gift-btn"   data-bs-toggle="modal"  data-bs-target="#giftModal" >
                    <span class="material-icons-outlined">card_giftcard</span> Send Gift ($54)
                </button>
            </div>
            <div class="post-tools">
                <div class="tools-list">
                    <div class="tool-item">
                        <span class="material-icons-outlined">schedule</span>
                        Schedule Post
                    </div>
                    <div class="tool-item">
                        <span class="material-icons-outlined">description</span>
                        Add Form
                    </div>
                    <div class="tool-item">
                        <span class="material-icons-outlined">add_circle</span>
                        Add Button
                    </div>
                    <div class="tool-item">
                        <span class="material-icons-outlined">star</span>
                        Make Premium
                    </div>
                    <div class="tool-item">
                        <span class="material-icons-outlined">campaign</span>
                        Add Ads
                    </div>
                    <div class="tool-item">
                        <span class="material-icons-outlined">payments</span>
                        Commission
                    </div>
                    <div class="tool-item">
                        <span class="material-icons-outlined">target</span>
                        Call to Action
                    </div>
                    <div class="tool-item">
                        <span class="material-icons-outlined">handshake</span>
                        Referral
                    </div>
                </div>
            </div>
        </div>

        <!-- Post 2 -->
        <div class="post-container">
            <div class="post-header">
                <div class="user-info">
                    <img src="https://i.pravatar.cc/40?img=2" alt="User Avatar" class="user-avatar">
                    <div>
                        <div class="username">Jane Smith</div>
                        <div class="timestamp">4 hours ago</div>
                    </div>
                </div>
                <button class="icon-btn">
                    <span class="material-icons-outlined">more_horiz</span>
                </button>
            </div>
            <div class="post-content">
                <img src="https://picsum.photos/800/400?random=2" alt="Post Image" class="post-image">
                <p class="post-caption">Just finished my morning workout! 💪 #Fitness #HealthyLifestyle</p>
            </div>
            <div class="post-actions">
                <button class="action-btn">
                    <span class="material-icons-outlined">favorite</span>
                    <span class="action-count">856</span>
                </button>
                <button class="action-btn">
                    <span class="material-icons-outlined">chat_bubble</span>
                    <span class="action-count">45</span>
                </button>
                <button class="action-btn">
                    <span class="material-icons-outlined">share</span>
                    <span class="action-count">Share</span>
                </button>
                <button class="action-btn">
                    <span class="material-icons-outlined">bookmark</span>
                    <span class="action-count">Save</span>
                </button>

           

                <button type="button" class="gift-btn"   data-bs-toggle="modal"  data-bs-target="#giftModal" >
                    <span class="material-icons-outlined">card_giftcard</span> Send Gift ($54)
                </button>

            </div>
            <div class="post-tools">
                <div class="tools-list">
                    <div class="tool-item">
                        <span class="material-icons-outlined">schedule</span>
                        Schedule Post
                    </div>
                    <div class="tool-item">
                        <span class="material-icons-outlined">description</span>
                        Add Form
                    </div>
                    <div class="tool-item">
                        <span class="material-icons-outlined">add_circle</span>
                        Add Button
                    </div>
                    <div class="tool-item">
                        <span class="material-icons-outlined">star</span>
                        Make Premium
                    </div>
                    <div class="tool-item">
                        <span class="material-icons-outlined">campaign</span>
                        Add Ads
                    </div>
                    <div class="tool-item">
                        <span class="material-icons-outlined">payments</span>
                        Commission
                    </div>
                    <div class="tool-item">
                        <span class="material-icons-outlined">target</span>
                        Call to Action
                    </div>
                    <div class="tool-item">
                        <span class="material-icons-outlined">handshake</span>
                        Referral
                    </div>
                </div>
            </div>
        </div>


        @include('backend.post.partials.modals')

        @include('backend.post.partials.gift-modal')

    </div>
    <!-- end col -->



    <div class="col-md-5 border-start border-1">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="">
                        <div class="card-body">


                            <div class="accordion accordion-flush" id="accordionFlushExample">
                                <!-- 1st Accordian  -->
                                @foreach($rightSidebarMain as $right)

                                
                                    @php
                                    $childTabs = $rightSidebarChildren[$right->id] ?? collect();
                                    @endphp


                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="flush-headingFour">
                                        <button class="accordion-button fw-medium collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#flush-collapse{{ $right->id }}"
                                            aria-expanded="false" aria-controls="flush-collapse{{ $right->id }}">
                                            {{ $right->name }}
                                        </button>
                                    </h2>
                                    <div id="flush-collapse{{ $right->id }}" class="accordion-collapse collapse"
                                        aria-labelledby="flush-heading{{ $right->id }}"
                                        data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body text-muted">
                                            <div class="w-100 user-chat mt-4 mt-sm-0 ms-lg-1">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <!-- Vertical Tabs Navigation -->
                                                            <div class="col-md-4 p-0">
                                                                <div class="nav flex-column nav-pills" id="v-pills-tab"
                                                                    role="tablist" aria-orientation="vertical">
                                                                    @php
                                                                        $childTabs = $rightSidebarChildren[$right->id] ?? collect();
                                                                        @endphp

                                                                    @foreach($childTabs as $index => $tab)
                                                                    <button
                                                                        class="nav-link w-100 text-start {{ $index === 0 ? 'active' : '' }}"
                                                                        id="v-tab-{{ $tab->id }}" data-bs-toggle="pill"
                                                                        data-bs-target="#v-tab-content-{{ $tab->id }}"
                                                                        type="button" role="tab"
                                                                        aria-controls="v-tab-content-{{ $tab->id }}"
                                                                        aria-selected="{{ $index === 0 ? 'true' : 'false' }}">
                                                                        {{ $tab->name }}
                                                                    </button>
                                                                    @endforeach
                                                                </div>
                                                            </div>

                                                            <!-- Tab Content -->
                                                            <div class="col-md-8 p-0">
                                                                <div class="tab-content" id="v-pills-tabContent">
                                                                    @foreach($childTabs as $index => $tab)
                                                                    <div class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}"
                                                                        id="v-tab-content-{{ $tab->id }}"
                                                                        role="tabpanel"
                                                                        aria-labelledby="v-tab-{{ $tab->id }}">
                                                                        <h5>{{ $tab->name }}</h5>
                                                                        <p class="text-muted">Put dynamic content here
                                                                            (form, table, details, etc.)</p>
                                                                    </div>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<div id="giftModalContainer"></div>

@endsection

@section('script')

<script>
document.getElementById("imagecaptionText").addEventListener("click", function() {
    if (this.innerText === "Click to edit caption") {
        this.innerText = ".";
    }
    this.focus();
});

document.getElementById("videocaptionText").addEventListener("click", function() {
    if (this.innerText === "Click to edit caption") {
        this.innerText = ".";
    }
    this.focus();
});
</script>
<script>
function openFileSelector(inputId) {
    document.getElementById(inputId).click();
}

document.getElementById('imageInput').addEventListener('change', function(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('imagePreview').src = e.target.result;
            document.getElementById('imagePreview').style.display = 'block';
            new bootstrap.Tab(document.querySelector('[href="#images"]')).show();
        };
        reader.readAsDataURL(file);
    }
});

document.getElementById('videoInput').addEventListener('change', function(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('videoPreview').src = e.target.result;
            document.getElementById('videoPreview').style.display = 'block';
            new bootstrap.Tab(document.querySelector('[href="#video"]')).show();
        };
        reader.readAsDataURL(file);
    }
});
</script>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const createHeading = document.getElementById('create-post-heading');
    const postTypeSelect = document.getElementById('post_type_select');
    const childCategorySelect = document.getElementById('child_category_select');

    postTypeSelect.addEventListener('change', function() {
        const selectedOption = postTypeSelect.options[postTypeSelect.selectedIndex];
        const typeName = selectedOption.getAttribute('data-name');
        const typeId = selectedOption.value;

        // Update Heading
        // if (typeName) {
        //     createHeading.innerText = `Create ${typeName}`;
        // } else {
        //     createHeading.innerText = 'Create Post';
        // }

        // Fetch child categories (from JSON)
        if (typeId) {
            fetch(`/categories/${typeId}/childrens`) // Correct API
                .then(response => response.json())
                .then(data => {
                    childCategorySelect.innerHTML =
                        '<option value="">-- Select Child Category --</option>';

                    data.forEach(child => {
                        const option = document.createElement('option');
                        option.value = child.id;
                        option.textContent = child.name;
                        childCategorySelect.appendChild(option);
                    });
                })
                .catch(error => {
                    console.error('Error fetching child categories:', error);
                });
        } else {
            childCategorySelect.innerHTML = '<option value="">-- Select Child Category --</option>';
        }
    });
});

// Shortcut click handling
function showCreateForm(name) {
    const createHeading = document.getElementById('create-post-heading');
    // createHeading.innerText = 'Create ' + name;

    const postTypeSelect = document.getElementById('post_type_select');
    for (let option of postTypeSelect.options) {
        if (option.getAttribute('data-name') === name) {
            option.selected = true;
            postTypeSelect.dispatchEvent(new Event('change'));
            break;
        }
    }
}
</script>


<!-- create post  -->



<script>
document.getElementById('add-new-post').addEventListener('click', function() {
    document.querySelector('.create-post-container').classList.remove('d-none');
});

document.querySelector('.close-button').addEventListener('click', function() {
    document.querySelector('.create-post-container').classList.add('d-none');
});



// Get all category buttons and modals
const categoryButtons = document.querySelectorAll('.category-button');
const modals = document.querySelectorAll('.modal');
const closeButtons = document.querySelectorAll('.close-button, .modal-button.secondary');
const ctaButton = document.querySelector('.cta-button');
const addFieldsButton = document.querySelector('.add-fields-button');

 


// Function to open modal
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('active');
    }
}

// Function to close modal
function closeModal(modal) {
    modal.classList.remove('active');
}

// Add click event listeners to category buttons
categoryButtons.forEach(button => {
    button.addEventListener('click', () => {
        const category = button.getAttribute('data-category');
        openModal(`${category}-modal`);
    });
});

// Add click event listener to CTA button
ctaButton.addEventListener('click', () => {
    openModal('cta-modal');
});

// Add click event listener to Add Fields button
addFieldsButton.addEventListener('click', () => {
    openModal('add-fields-modal');
});

// Add click event listeners to close buttons
closeButtons.forEach(button => {
    button.addEventListener('click', () => {
        const modal = button.closest('.modal');
        if (modal) {
            closeModal(modal);
        }
    });
});

// Close modal when clicking outside
modals.forEach(modal => {
    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            closeModal(modal);
        }
    });
});

// Close modal when pressing Escape key
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        modals.forEach(modal => {
            if (modal.classList.contains('active')) {
                closeModal(modal);
            }
        });
    }
});
</script>
 

<script>
    let selectedGift = null;
    let selectedGiftPrice = 0;

    function showAddMoney() {
        alert('Add money feature coming soon.');
    }

    function changeCategory(event, category) {
        document.querySelectorAll('.category-btn').forEach(btn => btn.classList.remove('active'));
        event.currentTarget.classList.add('active');

        document.querySelectorAll('.gift-item').forEach(item => {
            const isMatch = category === 'all' || item.dataset.category === category;
            item.style.display = isMatch ? 'block' : 'none';
        });

        selectedGift = null;
        selectedGiftPrice = 0;
        document.querySelectorAll('.gift-item .border').forEach(box => box.classList.remove('border-primary'));
    }

    function selectGift(element, price) {
        document.querySelectorAll('.gift-item .border').forEach(box => box.classList.remove('border-primary'));
        element.querySelector('.border').classList.add('border-primary');
        selectedGift = element;
        selectedGiftPrice = price;
    }

    function sendGift() {
        if (!selectedGift) {
            alert("Please select a gift.");
            return;
        }
        const balance = 50;
        if (selectedGiftPrice > balance) {
            alert("Insufficient balance.");
            return;
        }
        alert(`Gift sent! Amount: $${selectedGiftPrice}`);
        const modal = bootstrap.Modal.getInstance(document.getElementById('giftModal'));
        modal.hide();
    }
</script>



@endsection