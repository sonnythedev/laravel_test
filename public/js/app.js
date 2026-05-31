
//The following will basically get the row values and put it in edit field
function edit(id, name, qty, price) {
    document.getElementById('editId').value = id;
    document.getElementById('name').value = name;
    document.getElementById('qty').value = qty;
    document.getElementById('price').value = price;
}

//the following function hits the /products/delete route with id
//It will then delete that row
function deleteProduct(id) {
    if (confirm('Are you sure you want to delete this product?')) {
        let formData = new FormData();
        formData.append('id', id);

        fetch('/products/delete', {
            method: 'POST',
            body: formData,
            headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content}
        }).
        then(() => location.reload());
        //the reloading is necessary to refresh the data
    }
}

//the following adds the data
//it hits the products route with post data.. formData
document.getElementById('productForm').addEventListener('submit',
    function(e) {
    e.preventDefault();
    fetch('/products', {
        method: 'POST',
        body: new FormData(this),
        headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content}
    })
        .then(() => location.reload());
});


