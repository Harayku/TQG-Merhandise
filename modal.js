function openUpdateModal(id, model, description, specs, brand, category, stock, table) {
    // Populate the form fields with the selected row's data
    document.getElementById('updateId').value = id;
    document.getElementById('updateModel').value = model;
    document.getElementById('updateDescription').value = description;
    document.getElementById('updateSpecs').value = specs;
    document.getElementById('updateBrand').value = brand;
    document.getElementById('updateCategory').value = category;
    document.getElementById('updateTable').value = table;
    // Set the stock radio button
    stock = parseInt(stock);
    if (stock === 1) {
        document.getElementById('stockYes').checked = true;
    } else {
        document.getElementById('stockNo').checked = true;
    }

    // Show the modal
    document.getElementById('updateModal').style.display = 'block';
}

function closeUpdateModal() {
    // Hide the modal
    document.getElementById('updateModal').style.display = 'none';
}

function openCreateModal(table) {
    document.getElementById('createTable').value = table;
    document.getElementById('createModal').style.display = 'block';
}

function closeCreateModal() {
    document.getElementById('createModal').style.display = 'none';
}