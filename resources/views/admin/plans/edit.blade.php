<form id="PlanForm" action="{{ route('plan.update', $plan->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="row">

                {{-- Plan Name --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Name</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name', $plan->name) }}"
                           placeholder="Enter name">
                </div>

                {{-- Priority --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Priority</label>
                    <input type="number"
                           name="priority"
                           class="form-control"
                           value="{{ old('priority', $plan->priority) }}"
                           placeholder="Enter Priority">
                </div>

                {{-- Status --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="0" {{ $plan->status == 0 ? 'selected' : '' }}>Inactive</option>
                        <option value="1" {{ $plan->status == 1 ? 'selected' : '' }}>Active</option>
                    </select>
                </div>

            </div>
        </div>
    </div>

    {{-- ================= Plan Details ================= --}}
    <div class="card mt-3 shadow-sm border-0">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="mb-0">Plan Details</h6>
            <button type="button" class="btn btn-sm btn-primary" id="addMore">
                + Add More
            </button>
        </div>

        <div class="row p-3">
            <div class="card-body" id="planDetailsWrapper">

                @foreach($plan->details as $index => $detail)
                    <div class="row plan-detail-row mb-3">
                        <input type="hidden" name="details[{{ $loop->iteration }}][id]" value="{{ $detail->id }}">

                        <div class="col-md-7">
                            <label class="form-label">Point</label>
                            <input type="text"
                                   name="details[{{ $loop->iteration }}][point]"
                                   class="form-control detail-point"
                                   value="{{ $detail->point }}"
                                   placeholder="Enter plan point">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Show</label>
                            <select name="details[{{ $loop->iteration }}][show]" class="form-select detail-show">
                                <option value="1" {{ $detail->show == 1 ? 'selected' : '' }}>Yes</option>
                                <option value="0" {{ $detail->show == 0 ? 'selected' : '' }}>No</option>
                            </select>
                        </div>

                        <div class="col-md-2 d-flex align-items-end">
                            <button type="button" class="btn btn-danger removeRow w-100">
                                Remove
                            </button>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </div>

    {{-- Buttons --}}
    <div class="row p-3">
        <div class="text-end mt-3">
            <button type="submit" class="btn btn-success">Update Plan</button>
            <a href="{{ route('plan.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </div>
</form>
<script>
$(document).ready(function () {

    $('#addMore').click(function () {
        let index = $('.plan-detail-row').length;
        index++;
        let row = `
        <div class="row plan-detail-row mb-3">
            <div class="col-md-7">
                <label class="form-label">Point</label>
                <input type="text" name="details[${index}][point]" class="form-control detail-point"
                       placeholder="Enter plan point">
            </div>

            <div class="col-md-3">
                <label class="form-label">Show</label>
                <select name="details[${index}][show]" class="form-select detail-show">
                    <option value="">Select</option>
                    <option value="1">Yes</option>
                    <option value="0">No</option>
                </select>
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <button type="button" class="btn btn-danger removeRow w-100">Remove</button>
            </div>
        </div>
        `;

        $('#planDetailsWrapper').append(row);
        
    });

    $(document).on('click', '.removeRow', function () {
        $(this).closest('.plan-detail-row').remove();
    });

    // ================= FORM VALIDATION =================
    $('#PlanForm').validate({
        ignore: [],
        rules: {
            name: {
                required: true,
                minlength: 3
            },
            priority: {
                required: true,
                digits: true,
                min: 1
            },
            status: {
                required: true
            }
        },

        messages: {
            name: {
                required: "Plan name is required",
                minlength: "Minimum 3 characters required"
            },
            priority: {
                required: "Priority is required",
                digits: "Only numbers allowed",
                min: "Priority must be greater than 0"
            },
            status: {
                required: "Please select plan status"
            }
        },

        errorElement: 'span',
        errorClass: 'text-danger small',

        highlight: function (element) {
            $(element).addClass('is-invalid');
        },

        unhighlight: function (element) {
            $(element).removeClass('is-invalid');
        },

        submitHandler: function (form) {

            let valid = true;

            // validate plan detail points
            $('.detail-point').each(function () {
                if ($(this).val().trim() === '') {
                    $(this).addClass('is-invalid');
                    valid = false;
                } else {
                    $(this).removeClass('is-invalid');
                }
            });

            // validate show select
            $('.detail-show').each(function () {
                if ($(this).val() === '') {
                    $(this).addClass('is-invalid');
                    valid = false;
                } else {
                    $(this).removeClass('is-invalid');
                }
            });

            if (!valid) {
                return false;
            }

            form.submit();
        }
    });

});
</script>