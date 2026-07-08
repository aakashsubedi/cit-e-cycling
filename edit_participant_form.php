    <div class="card-header-custom">
        <span class="icon">✏️</span> Edit Participant Scores
    </div>
    <p class="text-secondary mb-3">Update the power output and distance for this participant. Name fields are read-only.</p>

    <form id="editForm" action="edit_participant.php" method="POST" novalidate>
        <div class="mb-3">
            <label for="firstname" class="form-label">Participant First Name</label>
            <input type="text" class="form-control" id="firstname" name="firstname" disabled value="<?php echo htmlspecialchars($participant['firstname']); ?>">
        </div>

        <div class="mb-3">
            <label for="surname" class="form-label">Participant Surname</label>
            <input type="text" class="form-control" id="surname" name="surname" disabled value="<?php echo htmlspecialchars($participant['surname']); ?>">
        </div>

        <div class="mb-3">
            <label for="power_output" class="form-label">Power Output (Watts) <span class="text-danger">*</span></label>
            <input type="number" class="form-control" id="power_output" name="power_output" min="0" step="0.01" required value="<?php echo htmlspecialchars($participant['power_output']); ?>">
            <div class="invalid-feedback">Please enter a valid power output (0 or above).</div>
        </div>

        <div class="mb-3">
            <label for="distance_travelled" class="form-label">Distance Travelled (KM) <span class="text-danger">*</span></label>
            <input type="number" class="form-control" id="distance_travelled" name="distance_travelled" min="0" step="0.01" required value="<?php echo htmlspecialchars($participant['distance']); ?>">
            <div class="invalid-feedback">Please enter a valid distance (0 or above).</div>
        </div>

        <input type="hidden" name="id" value="<?php echo htmlspecialchars($participant['id']); ?>">

        <div class="d-flex gap-2 flex-wrap">
            <button type="submit" class="btn btn-accent">💾 Update This Rider</button>
            <a href="view_participants_edit_delete.php" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>

    <script>
        (function () {
            'use strict';
            const form = document.getElementById('editForm');
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        })();
    </script>