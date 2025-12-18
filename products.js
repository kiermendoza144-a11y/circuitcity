// Apply filters
function applyFilters() {
    const brand = document.getElementById('brandFilter').value;
    const sort = document.getElementById('sortFilter').value;
    const search = new URLSearchParams(window.location.search).get('search') || '';
    
    let url = 'products.php?';
    if (search) url += `search=${encodeURIComponent(search)}&`;
    if (brand) url += `brand=${encodeURIComponent(brand)}&`;
    if (sort) url += `sort=${sort}`;
    
    window.location.href = url;
}
