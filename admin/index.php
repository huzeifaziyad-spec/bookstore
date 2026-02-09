<?php
require_once __DIR__ . '/../api/admin_required.php';
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
  <h1>Admin Dashboard</h1>
  <p class="topbar">
    <span class="links"><a href="../index.html">View site</a> | <a href="/book-mark-store/book-mark-store/api/logout.php">Logout</a></span>
    <button id="showAddBook" class="btn primary">Add Book</button>
  </p>

  <!-- Inline Add Book form (hidden by default) -->
  <div id="addBookContainer" style="display:none;margin-top:18px;">
    <div style="background:#fff;padding:16px;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,0.06);max-width:760px;">
      <h2>Add a Book</h2>
      <form id="adminAddBookForm" enctype="multipart/form-data">
        <label>Title<br><input type="text" name="title" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px"></label>
        <label>Author<br><input type="text" name="author" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px"></label>
        <label>Price<br><input type="number" name="price" step="0.01" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px"></label>
        <label>Category<br><input type="text" name="category" style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px"></label>
        <label>Stock<br><input type="number" name="quantity" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px"></label>
        <label>Rating (e.g. 4.5)<br><input type="number" name="rating" step="0.1" min="0" max="5" placeholder="4.5" style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px"></label>
        <div style="margin-top:8px">
          <label style="display:block"><input type="checkbox" name="is_featured"> Featured</label>
          <label style="display:block"><input type="checkbox" name="is_newarrival"> New Arrival</label>
          <label style="display:block"><input type="checkbox" name="is_bestseller"> Bestseller</label>
        </div>
        <label>Description<br><textarea name="description" rows="4" style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px"></textarea></label>
        <label>Cover Image<br><input type="file" name="image" accept="image/*" required></label>
        <div style="margin-top:10px">
          <button type="submit" style="padding:10px 14px;background:#2b7a78;color:#fff;border:0;border-radius:6px;cursor:pointer">Upload Book</button>
          <button type="button" id="cancelAddBook" style="padding:10px 12px;margin-left:8px;border:1px solid #ccc;border-radius:6px;cursor:pointer">Cancel</button>
        </div>
        <div id="addBookResult" style="margin-top:12px"></div>
      </form>
    </div>
  </div>

    <!-- Inline Edit Book form (hidden by default) -->
    <div id="editBookContainer" style="display:none;margin-top:18px;">
      <div style="background:#fff;padding:16px;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,0.06);max-width:760px;">
        <h2>Edit Book</h2>
        <form id="adminEditBookForm">
          <input type="hidden" name="id" id="edit_id">
          <label>Title<br><input type="text" id="edit_title" name="title" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px"></label>
          <label>Author<br><input type="text" id="edit_author" name="author" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px"></label>
          <label>Price<br><input type="number" id="edit_price" name="price" step="0.01" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px"></label>
          <label>Category<br><select id="edit_category" name="category_id" style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px"><option value="">-- none --</option></select></label>
          <label>Stock<br><input type="number" id="edit_quantity" name="quantity" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px"></label>
          <label>Rating (e.g. 4.5)<br><input type="number" id="edit_rating" name="rating" step="0.1" min="0" max="5" placeholder="4.5" style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px"></label>
          <div style="margin-top:8px">
            <label style="display:block"><input type="checkbox" id="edit_is_featured" name="is_featured"> Featured</label>
            <label style="display:block"><input type="checkbox" id="edit_is_newarrival" name="is_newarrival"> New Arrival</label>
            <label style="display:block"><input type="checkbox" id="edit_is_bestseller" name="is_bestseller"> Bestseller</label>
          </div>
          <label>Description<br><textarea id="edit_description" name="description" rows="4" style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px"></textarea></label>
          <div style="margin-top:10px">
            <button type="submit" style="padding:10px 14px;background:#2b7a78;color:#fff;border:0;border-radius:6px;cursor:pointer">Save Changes</button>
            <button type="button" id="cancelEditBook" style="padding:10px 12px;margin-left:8px;border:1px solid #ccc;border-radius:6px;cursor:pointer">Cancel</button>
          </div>
          <div id="editBookResult" style="margin-top:12px"></div>
        </form>
      </div>
    </div>

  <section>
    <h2>Summary</h2>
    <div id="summary">Loading summary...</div>
  </section>

  <section>
    <h2>Categories</h2>
    <div>
      <form id="addCategoryForm" onsubmit="return addCategory();">
        <input type="text" id="newCategoryName" placeholder="New category name" required>
        <button type="submit">Add Category</button>
      </form>
    </div>
    <div id="categories">Loading categories...</div>
  </section>

  <h2>Books</h2>
  <div id="books"></div>

  <h2>Users</h2>
  <div id="users"></div>

  <h2>Orders</h2>
  <div id="orders"></div>

  <script>
  async function loadBooks(){
    const res = await fetch('../api/admin_get_books.php');
    const books = await res.json();
    const el = document.getElementById('books');
    if(!Array.isArray(books)) return el.textContent='Failed to load books';
    // store books globally for edit usage
    window.booksData = books;
    let html = '<table><tr><th>ID</th><th>Title</th><th>Author</th><th>Category</th><th>Qty</th><th>Actions</th></tr>';
    books.forEach(b=>{
      html += `<tr><td>${b.id}</td><td>${b.title}</td><td>${b.author}</td><td>${b.category||''}</td><td>${b.quantity||0}</td><td>${b.is_featured?'<strong>Featured</strong> ':''}${b.is_newarrival?'<em>New</em> ':''}${b.is_bestseller?'<u>Bestseller</u> ':''}<br><button onclick="editBook(${b.id})">Edit</button> <button onclick="delBook(${b.id})">Delete</button></td></tr>`;
    });
    html += '</table>';
    el.innerHTML = html;
  }
  async function delBook(id){
    if(!confirm('Delete book?')) return;
    const res = await fetch('../api/admin_delete_book.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({id})});
    const data = await res.json();
    if(data.success) loadBooks(); else alert('Failed to delete');
  }

  async function loadUsers(){
    const res = await fetch('../api/admin_get_users.php');
    const users = await res.json();
    const el = document.getElementById('users');
    if(!Array.isArray(users)) return el.textContent='Failed to load users';
    let html = '<table><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Blocked</th></tr>';
    users.forEach(u=>{
      html += `<tr><td>${u.id}</td><td>${u.name}</td><td>${u.email}</td><td>${u.role}</td><td>${u.is_blocked}</td></tr>`;
    });
    html += '</table>';
    el.innerHTML = html;
  }

  async function loadOrders(){
    const res = await fetch('../api/admin_get_orders.php');
    const orders = await res.json();
    const el = document.getElementById('orders');
    if(!Array.isArray(orders)) return el.textContent='Failed to load orders';
    let html = '<table><tr><th>ID</th><th>User</th><th>Total</th><th>Status</th><th>Created</th></tr>';
    orders.forEach(o=>{
      html += `<tr><td>${o.id}</td><td>${o.user_name||o.user_email}</td><td>${o.total}</td><td>${o.status}</td><td>${o.created_at}</td></tr>`;
    });
    html += '</table>';
    el.innerHTML = html;
  }

  async function loadSummary(){
    const res = await fetch('../api/admin_sales_summary.php');
    const data = await res.json();
    const el = document.getElementById('summary');
    if (data.error) return el.textContent = 'Failed to load summary';
    el.innerHTML = `
      <div style="display:flex;gap:12px;flex-wrap:wrap">
        <div><strong>Total books:</strong> ${data.total_books}</div>
        <div><strong>Total users:</strong> ${data.total_users}</div>
        <div><strong>Total orders:</strong> ${data.total_orders}</div>
        <div><strong>Total sales:</strong> ${data.total_sales} birr</div>
      </div>
      <div style="margin-top:12px"><strong>Low stock:</strong>
        <ul>${(data.low_stock||[]).map(b=>`<li>${b.title} (qty: ${b.quantity})</li>`).join('')}</ul>
      </div>
    `;
  }

  async function loadCategories(){
    const res = await fetch('../api/get_categories.php');
    const cats = await res.json();
    const el = document.getElementById('categories');
    if (!Array.isArray(cats)) return el.textContent = 'Failed to load categories';
    let html = '<table><tr><th>ID</th><th>Name</th><th>Actions</th></tr>';
    cats.forEach(c=>{
      html += `<tr><td>${c.id}</td><td><input value="${c.name}" id="cat_name_${c.id}"></td><td><button onclick="updateCategory(${c.id})">Save</button> <button onclick="deleteCategory(${c.id})">Delete</button></td></tr>`;
    });
    html += '</table>';
    el.innerHTML = html;
  }

  async function addCategory(){
    const name = document.getElementById('newCategoryName').value.trim();
    if(!name) return false;
    const res = await fetch('../api/admin_add_category.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({name})});
    const data = await res.json();
    if(data.success){ document.getElementById('newCategoryName').value=''; loadCategories(); } else { alert('Failed to add'); }
    return false;
  }

  async function updateCategory(id){
    const name = document.getElementById('cat_name_'+id).value.trim();
    const res = await fetch('../api/admin_update_category.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({id,name})});
    const data = await res.json();
    if(!data.success) alert('Update failed'); else loadCategories();
  }

  async function deleteCategory(id){
    if(!confirm('Delete category? This will unassign it from books.')) return;
    const res = await fetch('../api/admin_delete_category.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({id})});
    const data = await res.json();
    if(!data.success) alert('Delete failed'); else loadCategories();
  }

  // initial loads
  loadSummary(); loadCategories(); loadBooks(); loadUsers(); loadOrders();

  // Add Book UI handlers
  document.getElementById('showAddBook').addEventListener('click', function(){
    document.getElementById('addBookContainer').style.display = 'block';
    this.style.display = 'none';
    window.scrollTo({top:0,behavior:'smooth'});
  });
  document.getElementById('cancelAddBook').addEventListener('click', function(){
    document.getElementById('addBookContainer').style.display = 'none';
    document.getElementById('showAddBook').style.display = 'inline-block';
  });

  document.getElementById('adminAddBookForm').addEventListener('submit', async function(e){
    e.preventDefault();
    const resEl = document.getElementById('addBookResult');
    resEl.textContent = '';
    const fd = new FormData(this);
    try{
      const res = await fetch('../api/add_book.php', { method: 'POST', body: fd });
      const data = await res.json();
      if(res.ok && data.success){
        resEl.style.color = '#175b2c'; resEl.textContent = 'Book added successfully.';
        this.reset();
        loadBooks();
        // hide form after short delay
        setTimeout(()=>{ document.getElementById('addBookContainer').style.display='none'; document.getElementById('showAddBook').style.display='inline-block'; }, 900);
      } else {
        resEl.style.color = '#6b1b1b'; resEl.textContent = data.error || 'Failed to add book';
      }
    } catch(err){
      resEl.style.color = '#6b1b1b'; resEl.textContent = 'Request failed: '+err.message;
    }
  });

  // Edit book handlers
  function editBook(id){
    const book = (window.booksData||[]).find(b=>b.id==id);
    if(!book) return alert('Book not found');
    // populate form
    document.getElementById('edit_id').value = book.id;
    document.getElementById('edit_title').value = book.title || '';
    document.getElementById('edit_author').value = book.author || '';
    document.getElementById('edit_price').value = book.price || '';
    document.getElementById('edit_quantity').value = book.quantity || 0;
    document.getElementById('edit_rating').value = typeof book.rating !== 'undefined' && book.rating !== null ? book.rating : '';
    document.getElementById('edit_description').value = book.description || '';
    document.getElementById('edit_is_featured').checked = !!book.is_featured;
    document.getElementById('edit_is_newarrival').checked = !!book.is_newarrival;
    document.getElementById('edit_is_bestseller').checked = !!book.is_bestseller;
    // load categories into select and set selected
    fetch('../api/get_categories.php').then(r=>r.json()).then(cats=>{
      const sel = document.getElementById('edit_category');
      sel.innerHTML = '<option value="">-- none --</option>' + (Array.isArray(cats)?cats.map(c=>`<option value="${c.id}">${c.name}</option>`).join(''): '');
      if(book.category_id) sel.value = book.category_id;
    }).catch(()=>{});

    document.getElementById('editBookContainer').style.display = 'block';
    window.scrollTo({top:0,behavior:'smooth'});
    document.getElementById('showAddBook').style.display = 'none';
  }

  document.getElementById('cancelEditBook').addEventListener('click', function(){
    document.getElementById('editBookContainer').style.display = 'none';
    document.getElementById('showAddBook').style.display = 'inline-block';
  });

  document.getElementById('adminEditBookForm').addEventListener('submit', async function(e){
    e.preventDefault();
    const id = document.getElementById('edit_id').value;
    const payload = {
      id: parseInt(id,10),
      title: document.getElementById('edit_title').value.trim(),
      author: document.getElementById('edit_author').value.trim(),
      price: parseFloat(document.getElementById('edit_price').value) || 0,
      quantity: parseInt(document.getElementById('edit_quantity').value,10) || 0,
      description: document.getElementById('edit_description').value.trim(),
      rating: (document.getElementById('edit_rating').value !== '' ? parseFloat(document.getElementById('edit_rating').value) : null),
      is_featured: document.getElementById('edit_is_featured').checked ? 1 : 0,
      is_newarrival: document.getElementById('edit_is_newarrival').checked ? 1 : 0,
      is_bestseller: document.getElementById('edit_is_bestseller').checked ? 1 : 0,
    };
    const catVal = document.getElementById('edit_category').value;
    if(catVal) payload.category_id = parseInt(catVal,10);

    try{
      const res = await fetch('../api/admin_update_book.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(payload)});
      const data = await res.json();
      const resEl = document.getElementById('editBookResult');
      if(res.ok && data.success){
        resEl.style.color='#175b2c'; resEl.textContent='Book updated successfully';
        loadBooks();
        setTimeout(()=>{ document.getElementById('editBookContainer').style.display='none'; document.getElementById('showAddBook').style.display='inline-block'; },800);
      } else {
        resEl.style.color='#6b1b1b'; resEl.textContent = data.error || 'Update failed';
      }
    } catch(err){
      document.getElementById('editBookResult').style.color='#6b1b1b'; document.getElementById('editBookResult').textContent = 'Request failed: '+err.message;
    }
  });
  </script>
</body>
</html>
