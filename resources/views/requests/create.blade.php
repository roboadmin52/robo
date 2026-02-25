@extends('layouts.tabler')

@section('header')
<div class="row g-2 align-items-center">
    <div class="col">
        <h2 class="page-title">New Request</h2>
    </div>
</div>
@endsection

@section('content')
<div x-data="requestWizard()">
    <div class="card">
        <div class="card-body">
            <div class="mb-4">
                <ul class="steps steps-green steps-counter">
                    <li class="step-item" :class="{ 'active': step === 1 }">Category</li>
                    <li class="step-item" :class="{ 'active': step === 2 }">Service</li>
                    <li class="step-item" :class="{ 'active': step === 3 }">Details</li>
                    <li class="step-item" :class="{ 'active': step === 4 }">Review</li>
                </ul>
            </div>

            <form action="{{ route('requests.store') }}" method="POST" id="request-form" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="service_id" :value="selectedService?.id">

                <div x-show="errorMessage" class="alert alert-danger" x-text="errorMessage"></div>

                <!-- Step 1: Category -->
                <div x-show="step === 1">
                    <div class="row row-cards">
                        @foreach($categories as $category)
                        <div class="col-sm-6 col-md-4 col-lg-3">
                            <label class="form-selectgroup-item w-100">
                                <input type="radio" name="category_id" value="{{ $category->id }}" class="form-selectgroup-input" @click="selectCategory({{ json_encode($category) }})">
                                <span class="form-selectgroup-label d-flex align-items-center p-3">
                                    <span class="avatar avatar-sm bg-blue-lt me-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9" /></svg>
                                    </span>
                                    <span class="text-start">
                                        <span class="d-block font-weight-medium">{{ $category->name }}</span>
                                    </span>
                                </span>
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Step 2: Service -->
                <div x-show="step === 2" x-cloak>
                    <div class="row row-cards" x-show="selectedCategory">
                        <template x-for="service in selectedCategory?.services" :key="service.id">
                            <div class="col-md-6">
                                <label class="form-selectgroup-item w-100">
                                    <input type="radio" name="temp_service_id" :value="service.id" class="form-selectgroup-input" @click="selectService(service)">
                                    <span class="form-selectgroup-label d-flex align-items-center p-3 text-start">
                                        <div>
                                            <div class="font-weight-medium" x-text="service.name"></div>
                                            <div class="text-muted small" x-text="service.description"></div>
                                        </div>
                                    </span>
                                </label>
                            </div>
                        </template>
                    </div>
                    <div class="mt-4 d-flex">
                        <button type="button" @click="step = 1" class="btn btn-link">Back</button>
                    </div>
                </div>

                <!-- Step 3: Details -->
                <div x-show="step === 3" x-cloak>
                    <div id="dynamic-fields" class="row g-3">
                        <p class="text-muted" x-show="!fields.length">No additional details required for this service.</p>
                        <template x-for="field in fields" :key="field.id">
                            <div class="col-12" x-show="isVisible(field)">
                                <label class="form-label" x-text="field.label"></label>

                                <template x-if="field.type === 'text'">
                                    <input type="text" :name="'fields[' + field.id + ']'" class="form-control" :required="field.is_required && isVisible(field)" x-model="formValues[field.id]">
                                </template>

                                <template x-if="field.type === 'textarea'">
                                    <textarea :name="'fields[' + field.id + ']'" class="form-control" rows="3" :required="field.is_required && isVisible(field)" x-model="formValues[field.id]"></textarea>
                                </template>

                                <template x-if="field.type === 'date'">
                                    <input type="date" :name="'fields[' + field.id + ']'" class="form-control" :required="field.is_required && isVisible(field)" x-model="formValues[field.id]">
                                </template>

                                <template x-if="field.type === 'time'">
                                    <input type="time" :name="'fields[' + field.id + ']'" class="form-control" :required="field.is_required && isVisible(field)" x-model="formValues[field.id]">
                                </template>

                                <template x-if="field.type === 'select'">
                                    <select :name="'fields[' + field.id + ']'" class="form-select" :required="field.is_required && isVisible(field)" x-model="formValues[field.id]">
                                        <option value="">Choose...</option>
                                        <template x-for="opt in field.options" :key="opt.id">
                                            <option :value="opt.value" x-text="opt.label"></option>
                                        </template>
                                    </select>
                                </template>

                                <template x-if="field.type === 'file'">
                                    <input type="file" :name="'fields[' + field.id + ']'" class="form-control" :required="field.is_required && isVisible(field)">
                                </template>

                                <template x-if="field.type === 'radio'">
                                    <div class="form-selectgroup form-selectgroup-boxes d-flex flex-column">
                                        <template x-for="opt in field.options" :key="opt.id">
                                            <label class="form-selectgroup-item flex-fill">
                                                <input type="radio" :name="'fields[' + field.id + ']'" :value="opt.value" class="form-selectgroup-input" x-model="formValues[field.id]" :required="field.is_required && isVisible(field)">
                                                <div class="form-selectgroup-label d-flex align-items-center p-3">
                                                    <div class="me-3">
                                                        <span class="form-selectgroup-check"></span>
                                                    </div>
                                                    <div>
                                                        <span x-text="opt.label"></span>
                                                    </div>
                                                </div>
                                            </label>
                                        </template>
                                    </div>
                                </template>

                                <template x-if="field.type === 'checkbox'">
                                    <div class="form-selectgroup form-selectgroup-boxes d-flex flex-column">
                                        <template x-for="opt in field.options" :key="opt.id">
                                            <label class="form-selectgroup-item flex-fill">
                                                <input type="checkbox" :name="'fields[' + field.id + '][]'" :value="opt.value" class="form-selectgroup-input">
                                                <div class="form-selectgroup-label d-flex align-items-center p-3">
                                                    <div class="me-3">
                                                        <span class="form-selectgroup-check"></span>
                                                    </div>
                                                    <div>
                                                        <span x-text="opt.label"></span>
                                                    </div>
                                                </div>
                                            </label>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>
                    <div class="mt-4 d-flex">
                        <button type="button" @click="step = 2" class="btn btn-link">Back</button>
                        <button type="button" @click="step = 4" class="btn btn-primary ms-auto">Next Step</button>
                    </div>
                </div>

                <!-- Step 4: Review -->
                <div x-show="step === 4" x-cloak>
                    <div class="card card-sm">
                        <div class="card-body">
                            <h4 class="card-title">Request Summary</h4>
                            <dl class="row">
                                <dt class="col-5">Category:</dt>
                                <dd class="col-7" x-text="selectedCategory?.name"></dd>
                                <dt class="col-5">Service:</dt>
                                <dd class="col-7" x-text="selectedService?.name"></dd>
                            </dl>
                        </div>
                    </div>
                    <p class="text-muted mt-3">Please confirm that all details provided are correct before submitting.</p>
                    <div class="mt-4 d-flex">
                        <button type="button" @click="step = 3" class="btn btn-link">Back</button>
                        <button type="submit" class="btn btn-success ms-auto">Submit Request</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function requestWizard() {
        return {
            step: 1,
            selectedCategory: null,
            selectedService: null,
            fields: [],
            formValues: {},
            errorMessage: '',
            selectCategory(cat) {
                this.selectedCategory = cat;
                this.step = 2;
            },
            async selectService(service) {
                this.selectedService = service;
                this.errorMessage = '';
                // Fetch dynamic fields for this service
                try {
                    const response = await fetch(`/api/services/${service.id}/fields`);
                    if (!response.ok) {
                        const err = await response.json();
                        throw new Error(err.error || 'Failed to fetch service details');
                    }
                    this.fields = await response.json();
                    this.formValues = {};
                    this.fields.forEach(f => {
                        this.formValues[f.id] = '';
                    });
                } catch (e) {
                    this.fields = [];
                    this.errorMessage = e.message;
                }
                this.step = 3;
            },
            isVisible(field) {
                if (!field.parent_field_id) return true;
                return this.formValues[field.parent_field_id] == field.parent_field_value;
            }
        }
    }
</script>

<style>
    [x-cloak] { display: none !important; }
</style>
@endsection
