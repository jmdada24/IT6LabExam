async function loadCourses() {
  const table = document.querySelector('#courses-table tbody');
  table.innerHTML = '';
  const res = await apiGet(API.courses);
  if (!res.ok) return;
  res.data.forEach(c => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${c.id}</td>
      <td><strong>${c.code}</strong></td>
      <td>${c.name}</td>
      <td class="row-muted">${c.description ?? ''}</td>
      <td class="actions">
        <button class="ok" data-edit="${c.id}">Edit</button>
        <button class="danger" data-del="${c.id}">Delete</button>
      </td>`;
    table.appendChild(tr);
  });
}

async function submitCourse(e) {
  e.preventDefault();
  const id = document.getElementById('course-id').value;
  const payload = {
    code: document.getElementById('course-code').value.trim(),
    name: document.getElementById('course-name').value.trim(),
    description: document.getElementById('course-desc').value.trim(),
  };
  
  // Check for empty fields
  if (!payload.code || !payload.name) {
    showToast('Validation Error', 'Course code and name are required', 'error');
    return;
  }
  
  // Check if course code already exists (only for new courses or if code changed)
  const allCourses = await apiGet(API.courses);
  if (allCourses.ok) {
    const duplicate = allCourses.data.find(c => 
      c.code.toUpperCase() === payload.code.toUpperCase() && c.id != id
    );
    
    if (duplicate) {
      showToast('Duplicate Course Code', `Course code "${payload.code}" is already in use. Please choose a different code.`, 'error');
      return;
    }
  }
  
  const res = id
    ? await apiPut(`${API.courses}?id=${id}`, payload)
    : await apiPost(API.courses, payload);

  if (!res.ok) {
    showToast('Error', res.error || 'Failed to save course', 'error');
    return;
  }
  
  showToast(id ? 'Course Updated' : 'Course Added', `${payload.code} - ${payload.name} saved successfully`, 'success');
  
  // Reset form and reload tables
  clearCourseForm();
  await loadCourses();
  // Update student course dropdown if it exists
  if (typeof window.loadCourseOptions === 'function') {
    await window.loadCourseOptions();
  }
}

function clearCourseForm() {
  document.getElementById('course-id').value = '';
  document.getElementById('course-code').value = '';
  document.getElementById('course-name').value = '';
  document.getElementById('course-desc').value = '';
  const btn = document.getElementById('btn-course-save');
  if (btn) btn.textContent = 'Save Course';
}

function coursesTableClick(e) {
  if (e.target.dataset.edit) {
    const id = e.target.dataset.edit;
    apiGet(`${API.courses}?id=${id}`).then(res => {
      if (!res.ok) {
        showToast('Error', 'Failed to load course', 'error');
        return;
      }
      document.getElementById('course-id').value = res.data.id;
      document.getElementById('course-code').value = res.data.code;
      document.getElementById('course-name').value = res.data.name;
      document.getElementById('course-desc').value = res.data.description ?? '';
      const btn = document.getElementById('btn-course-save');
      if (btn) btn.textContent = 'Update Course';
      showToast('Edit Mode', 'Editing course details', 'info');
    });
  }
  if (e.target.dataset.del) {
    const id = e.target.dataset.del;
    showConfirmModal(
      'Delete Course?',
      'Students enrolled in this course will be unassigned. This action cannot be undone.',
      async () => {
        const res = await apiDelete(`${API.courses}?id=${id}`);
        if (!res.ok) {
          showToast('Error', 'Failed to delete course', 'error');
          return;
        }
        showToast('Course Deleted', 'Course removed successfully', 'success');
        await loadCourses();
        // Update student course dropdown if it exists
        if (typeof window.loadCourseOptions === 'function') {
          await window.loadCourseOptions();
        }
      }
    );
  }
}

window.loadCourses = loadCourses;
window.submitCourse = submitCourse;
window.clearCourseForm = clearCourseForm;
window.coursesTableClick = coursesTableClick;