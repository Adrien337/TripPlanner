function addStep() {
    const container = document.getElementById('steps-container');
    const stepItem = document.createElement('div');
    stepItem.className = 'step-item';
    stepItem.innerHTML = `
        <input type="text" name="step_destination[]" placeholder="Destination (ex: Kyoto)" required>
        <input type="text" name="step_duration[]" placeholder="Durée (ex: 3 jours)" required>
        <button type="button" class="btn btn-danger btn-small" onclick="removeStep(this)">✕</button>
    `;
    container.appendChild(stepItem);
}

function removeStep(button) {
    const container = document.getElementById('steps-container');
    if (container.children.length > 1) {
        button.parentElement.remove();
    } else {
        alert('Un voyage doit contenir au moins une étape.');
    }
}
