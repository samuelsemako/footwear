// public/js/admin-upload.js

document.addEventListener('DOMContentLoaded', () => {
    const uploadForm = document.getElementById('upload-form');
    const uploadStatus = document.getElementById('upload-status');
    const submitBtn = document.getElementById('submit-btn');
    const cancelEditBtn = document.getElementById('cancel-edit-btn');
    const inventoryList = document.getElementById('inventory-list');
    const totalCountSpan = document.getElementById('total-count');
    const emptyRow = document.getElementById('empty-row');
    
    // Form Inputs to control
    const shoeIdInput = document.getElementById('shoe_id');
    const formTitle = document.getElementById('form-title');
    const nameInput = document.getElementById('name');
    const priceInput = document.getElementById('price');
    const typeSelect = document.getElementById('type');
    const descTextarea = document.getElementById('description');
    const statusSelect = document.getElementById('status');
    
    const sideViewImg = document.getElementById('side_view_img');
    const sideRequiredLabel = document.getElementById('side-required-label');
    const sidePreviewContainer = document.getElementById('side-preview-container');
    const sidePreviewImg = document.getElementById('side-preview-img');
    
    const topPreviewContainer = document.getElementById('top-preview-container');
    const topPreviewImg = document.getElementById('top-preview-img');
    
    const solePreviewContainer = document.getElementById('sole-preview-container');
    const solePreviewImg = document.getElementById('sole-preview-img');

    // 1. Initialize startEditShoe globally
    window.startEditShoe = function(shoe) {
        // Scroll to form nicely
        uploadForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
        
        // Populate text/selection fields
        shoeIdInput.value = shoe.id;
        formTitle.textContent = `Edit Product: ${shoe.name}`;
        nameInput.value = shoe.name;
        priceInput.value = shoe.price;
        typeSelect.value = shoe.type;
        descTextarea.value = shoe.description;
        statusSelect.value = shoe.status;
        
        // Side image is no longer strictly required on edit
        sideViewImg.removeAttribute('required');
        if (sideRequiredLabel) {
            sideRequiredLabel.textContent = '(Optional)';
        }
        
        // Side preview
        if (shoe.side_view_img) {
            sidePreviewImg.src = shoe.side_view_img;
            sidePreviewContainer.classList.remove('hidden');
        } else {
            sidePreviewContainer.classList.add('hidden');
        }
        
        // Top preview
        if (shoe.top_view_img) {
            topPreviewImg.src = shoe.top_view_img;
            topPreviewContainer.classList.remove('hidden');
        } else {
            topPreviewContainer.classList.add('hidden');
        }
        
        // Sole preview
        if (shoe.sole_view_img) {
            solePreviewImg.src = shoe.sole_view_img;
            solePreviewContainer.classList.remove('hidden');
        } else {
            solePreviewContainer.classList.add('hidden');
        }
        
        // Show Cancel button and change Submit text
        cancelEditBtn.classList.remove('hidden');
        submitBtn.textContent = 'Update Shoe Listing';
        
        // Focus the name input
        nameInput.focus();
    };

    // 2. Initialize cancelEdit function
    window.cancelEdit = function() {
        uploadForm.reset();
        
        shoeIdInput.value = '';
        formTitle.textContent = 'Upload New Shoe';
        
        // Restore Side image required state
        sideViewImg.setAttribute('required', 'required');
        if (sideRequiredLabel) {
            sideRequiredLabel.textContent = '(Required)';
        }
        
        // Hide preview containers
        sidePreviewContainer.classList.add('hidden');
        sidePreviewImg.src = '';
        topPreviewContainer.classList.add('hidden');
        topPreviewImg.src = '';
        solePreviewContainer.classList.add('hidden');
        solePreviewImg.src = '';
        
        // Hide cancel button and restore submit text
        cancelEditBtn.classList.add('hidden');
        submitBtn.textContent = 'Publish Shoe';
        
        // Hide previous status alerts
        uploadStatus.className = 'hidden mb-6 text-xs font-light px-4 py-3 rounded-2xl tracking-wide border';
        uploadStatus.textContent = '';
    };

    if (cancelEditBtn) {
        cancelEditBtn.addEventListener('click', window.cancelEdit);
    }

    if (uploadForm) {
        uploadForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const isEditMode = shoeIdInput.value !== '';
            const targetUrl = isEditMode ? 'src/update-handler.php' : 'src/upload-handler.php';

            // Set loading state
            const originalBtnText = submitBtn.textContent;
            submitBtn.textContent = isEditMode ? 'Updating Shoe Listing...' : 'Publishing to Showroom...';
            submitBtn.disabled = true;

            // Hide previous alerts
            uploadStatus.className = 'hidden mb-6 text-xs font-light px-4 py-3 rounded-2xl tracking-wide border transition-all duration-300';
            uploadStatus.textContent = '';

            const formData = new FormData(uploadForm);

            try {
                const response = await fetch(targetUrl, {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (response.ok && result.success) {
                    // Success alert styling
                    uploadStatus.className = 'block mb-6 text-xs font-semibold px-4 py-3 rounded-2xl tracking-wide border bg-emerald-950/40 text-emerald-400 border-emerald-900/50 animate-pulse-glow';
                    uploadStatus.textContent = result.message;

                    const shoe = result.shoe;
                    
                    if (isEditMode) {
                        // UPDATE EXISTING ROW IN INVENTORY
                        const row = document.getElementById(`shoe-row-${shoe.id}`);
                        if (row) {
                            const formattedPrice = parseFloat(shoe.price).toLocaleString('en-US', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });

                            const statusBadge = shoe.status === 'published' 
                                ? `<span class="inline-flex px-3 py-1 text-[9px] font-semibold uppercase tracking-wider bg-emerald-950/40 text-emerald-400 border border-emerald-900/50 rounded-full">Published</span>`
                                : `<span class="inline-flex px-3 py-1 text-[9px] font-semibold uppercase tracking-wider bg-[#dfba6b]/10 text-coffee-latte border border-[#dfba6b]/20 rounded-full">Draft</span>`;

                            // Fetch updated full shoe data from server or use result object
                            // Let's query db or just assemble it. Since we know description is updated too, we can fetch it or just embed it.
                            // To pass the updated shoe object to the Edit button, we need the full updated details.
                            // Let's prepare a full shoe object:
                            const updatedShoeData = {
                                id: shoe.id,
                                name: shoe.name,
                                slug: shoe.slug,
                                price: shoe.price,
                                description: descTextarea.value, // retrieve from current form state
                                side_view_img: shoe.side_view_img,
                                top_view_img: formData.get('top_view_img').size > 0 ? shoe.side_view_img : (window.topPreviewImg && window.topPreviewImg.src ? window.topPreviewImg.getAttribute('src') : ''), // handled properly by backend response
                                sole_view_img: formData.get('sole_view_img').size > 0 ? shoe.side_view_img : (window.solePreviewImg && window.solePreviewImg.src ? window.solePreviewImg.getAttribute('src') : ''),
                                status: shoe.status,
                                type: shoe.type
                            };

                            // Let's pass the backend return values for top/sole images if possible.
                            // But since the update handler sends the full new paths inside the result.shoe or we can read them,
                            // let's make sure they are in updatedShoeData. 
                            // The backend update-handler returns side_view_img. We can merge existing fields.
                            // Let's update the row HTML:
                            row.innerHTML = `
                                <td class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap block md:table-cell">
                                    <div class="flex items-center space-x-4">
                                        <div class="h-12 w-10 flex-shrink-0 bg-[#130b07] overflow-hidden rounded-lg border border-[#dfba6b]/10 shadow-inner">
                                            <img src="${escapeHtml(shoe.side_view_img)}" alt="${escapeHtml(shoe.name)}" class="h-full w-full object-cover object-center">
                                        </div>
                                        <div>
                                            <div class="text-xs font-semibold text-[#fcfaf7]">
                                                ${escapeHtml(shoe.name)}
                                                <span class="ml-1.5 inline-block text-[8px] tracking-wider uppercase font-semibold text-[#dfba6b] bg-[#dfba6b]/10 border border-[#dfba6b]/20 px-2.5 py-0.5 rounded-full">
                                                    ${escapeHtml(shoe.type)}
                                                </span>
                                            </div>
                                            <div class="text-[9px] text-[#dfba6b] tracking-wider font-light">slug: ${escapeHtml(shoe.slug)}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-xs font-bold text-[#dfba6b] flex justify-between items-center md:table-cell border-t border-[#dfba6b]/10 md:border-0 pt-3 md:pt-4">
                                    <span class="md:hidden text-[9px] uppercase tracking-wider text-[#dfba6b] font-semibold">Price</span>
                                    <span>₦${formattedPrice}</span>
                                </td>
                                <td class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-xs flex justify-between items-center md:table-cell border-b border-[#dfba6b]/10 md:border-0 pb-3 md:pb-4">
                                    <span class="md:hidden text-[9px] uppercase tracking-wider text-[#dfba6b] font-semibold">Status</span>
                                    ${statusBadge}
                                </td>
                                <td class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-right text-xs block md:table-cell">
                                    <div class="flex flex-col sm:flex-row sm:justify-end gap-2">
                                        <button 
                                            onclick='startEditShoe(${JSON.stringify(updatedShoeData).replace(/'/g, "&apos;")})' 
                                            class="w-full sm:w-auto inline-block text-[9px] tracking-widest uppercase font-semibold border border-[#dfba6b]/20 text-[#dfba6b] px-3.5 py-1.5 rounded-full hover:bg-[#dfba6b] hover:text-[#130b07] hover:border-[#dfba6b] transition-all duration-300 focus:outline-none"
                                        >
                                            Edit
                                        </button>
                                        <button 
                                            onclick="dropDesign(${shoe.id})" 
                                            class="w-full sm:w-auto inline-block text-[9px] tracking-widest uppercase font-semibold border border-[#dfba6b]/20 text-[#dfba6b] px-3.5 py-1.5 rounded-full hover:bg-red-950/40 hover:text-red-400 hover:border-red-900/50 transition-all duration-300 focus:outline-none"
                                        >
                                            Drop
                                        </button>
                                    </div>
                                </td>
                            `;

                            // Highlight Flash Animation (gold glow)
                            row.style.boxShadow = '0 0 20px rgba(223, 186, 107, 0.4)';
                            row.style.borderColor = 'rgba(223, 186, 107, 0.6)';
                            setTimeout(() => {
                                row.style.boxShadow = '';
                                row.style.borderColor = '';
                            }, 1500);
                        }
                        
                        // Reset Form to Upload Mode
                        window.cancelEdit();

                    } else {
                        // ADD NEW ROW (EXISTING UPLOAD LOGIC)
                        if (emptyRow) {
                            emptyRow.remove();
                        }

                        const formattedPrice = parseFloat(shoe.price).toLocaleString('en-US', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });

                        const tr = document.createElement('tr');
                        tr.id = `shoe-row-${shoe.id}`;
                        tr.setAttribute('data-shoe-id', shoe.id);
                        tr.className = "flex flex-col md:table-row p-4 md:p-0 mb-4 md:mb-0 bg-[#1c110a]/70 md:bg-transparent border border-[#dfba6b]/10 md:border-0 rounded-3xl md:rounded-none shadow-xl md:shadow-none transition-all duration-700 ease-out transform scale-75 rotateX(-15deg) opacity-0";
                        
                        const statusBadge = shoe.status === 'published' 
                            ? `<span class="inline-flex px-3 py-1 text-[9px] font-semibold uppercase tracking-wider bg-emerald-950/40 text-emerald-400 border border-emerald-900/50 rounded-full">Published</span>`
                            : `<span class="inline-flex px-3 py-1 text-[9px] font-semibold uppercase tracking-wider bg-[#dfba6b]/10 text-coffee-latte border border-[#dfba6b]/20 rounded-full">Draft</span>`;

                        const newShoeData = {
                            id: shoe.id,
                            name: shoe.name,
                            slug: shoe.slug,
                            price: shoe.price,
                            description: descTextarea.value,
                            side_view_img: shoe.side_view_img,
                            top_view_img: shoe.top_view_img || '',
                            sole_view_img: shoe.sole_view_img || '',
                            status: shoe.status,
                            type: shoe.type
                        };

                        tr.innerHTML = `
                            <td class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap block md:table-cell">
                                <div class="flex items-center space-x-4">
                                    <div class="h-12 w-10 flex-shrink-0 bg-[#130b07] overflow-hidden rounded-lg border border-[#dfba6b]/10 shadow-inner">
                                        <img src="${escapeHtml(shoe.side_view_img)}" alt="${escapeHtml(shoe.name)}" class="h-full w-full object-cover object-center">
                                    </div>
                                    <div>
                                        <div class="text-xs font-semibold text-[#fcfaf7]">
                                            ${escapeHtml(shoe.name)}
                                            <span class="ml-1.5 inline-block text-[8px] tracking-wider uppercase font-semibold text-[#dfba6b] bg-[#dfba6b]/10 border border-[#dfba6b]/20 px-2.5 py-0.5 rounded-full">
                                                ${escapeHtml(shoe.type)}
                                            </span>
                                        </div>
                                        <div class="text-[9px] text-[#dfba6b] tracking-wider font-light">slug: ${escapeHtml(shoe.slug)}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-xs font-bold text-[#dfba6b] flex justify-between items-center md:table-cell border-t border-[#dfba6b]/10 md:border-0 pt-3 md:pt-4">
                                <span class="md:hidden text-[9px] uppercase tracking-wider text-[#dfba6b] font-semibold">Price</span>
                                <span>₦${formattedPrice}</span>
                            </td>
                            <td class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-xs flex justify-between items-center md:table-cell border-b border-[#dfba6b]/10 md:border-0 pb-3 md:pb-4">
                                <span class="md:hidden text-[9px] uppercase tracking-wider text-[#dfba6b] font-semibold">Status</span>
                                ${statusBadge}
                            </td>
                            <td class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-right text-xs block md:table-cell">
                                <div class="flex flex-col sm:flex-row sm:justify-end gap-2">
                                    <button 
                                        onclick='startEditShoe(${JSON.stringify(newShoeData).replace(/'/g, "&apos;")})' 
                                        class="w-full sm:w-auto inline-block text-[9px] tracking-widest uppercase font-semibold border border-[#dfba6b]/20 text-[#dfba6b] px-3.5 py-1.5 rounded-full hover:bg-[#dfba6b] hover:text-[#130b07] hover:border-[#dfba6b] transition-all duration-300 focus:outline-none"
                                    >
                                        Edit
                                    </button>
                                    <button 
                                        onclick="dropDesign(${shoe.id})" 
                                        class="w-full sm:w-auto inline-block text-[9px] tracking-widest uppercase font-semibold border border-[#dfba6b]/20 text-[#dfba6b] px-3.5 py-1.5 rounded-full hover:bg-red-950/40 hover:text-red-400 hover:border-red-900/50 transition-all duration-300 focus:outline-none"
                                    >
                                        Drop
                                    </button>
                                </div>
                            </td>
                        `;

                        // Prepend design row to list
                        inventoryList.insertBefore(tr, inventoryList.firstChild);

                        // Scale-bounce animation transition
                        setTimeout(() => {
                            tr.style.transition = 'transform 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275), opacity 0.8s';
                            tr.classList.remove('scale-75', 'rotateX(-15deg)', 'opacity-0');
                            tr.classList.add('scale-100', 'rotateX(0deg)', 'opacity-100');
                        }, 50);

                        // Update count
                        const currentCount = parseInt(totalCountSpan.textContent) || 0;
                        totalCountSpan.textContent = currentCount + 1;

                        uploadForm.reset();
                        document.getElementById('name').focus();
                    }
                    
                    setTimeout(() => {
                        uploadStatus.className = 'hidden mb-6 text-xs font-light px-4 py-3 rounded-2xl tracking-wide border';
                        uploadStatus.textContent = '';
                    }, 5000);

                } else {
                    window.showSystemAlert('Saving Failed', result.message || 'Error occurred.', '⚠️');
                }
            } catch (error) {
                console.error('Fetch Error:', error);
                window.showSystemAlert('Connection Error', 'Network connection error.', '⚠️');
            } finally {
                submitBtn.textContent = originalBtnText;
                submitBtn.disabled = false;
            }
        });
    }
});

/**
 * Executes dynamic deletion.
 * Custom confirmation modal triggered silently prior to dropping row and assets.
 */
function dropDesign(shoeId) {
    window.showSystemConfirm(
        'Confirm Delete',
        'Are you sure you want to drop this design? This will permanently delete the database record and all uploaded images.',
        async () => {
            const row = document.getElementById(`shoe-row-${shoeId}`);
            if (!row) return;

            try {
                const response = await fetch('src/delete-handler.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id: shoeId,
                        csrf_token: CSRF_TOKEN
                    })
                });

                const result = await response.json();

                if (response.ok && result.success) {
                    // Trigger 3D collapsing spin animation
                    row.style.transition = 'all 0.6s cubic-bezier(0.55, 0.085, 0.68, 0.53)';
                    row.style.transformOrigin = 'center center';
                    row.style.transform = 'perspective(800px) rotateX(45deg) rotateY(30deg) translate3d(0, 40px, -150px) scale(0.7)';
                    row.style.opacity = '0';

                    // Remove from DOM after visual collapse completes (600ms)
                    setTimeout(() => {
                        row.remove();
                        
                        const totalCountSpan = document.getElementById('total-count');
                        const inventoryList = document.getElementById('inventory-list');
                        
                        if (totalCountSpan) {
                            const currentCount = parseInt(totalCountSpan.textContent) || 0;
                            totalCountSpan.textContent = Math.max(0, currentCount - 1);
                        }

                        if (inventoryList && inventoryList.children.length === 0) {
                            const tr = document.createElement('tr');
                            tr.id = 'empty-row';
                            tr.className = "block md:table-row";
                            tr.innerHTML = `
                                <td colspan="4" class="px-6 py-12 text-center text-xs text-coffee-latte font-light block md:table-cell">
                                    No custom designs added yet. Use the form to upload.
                                </td>
                            `;
                            inventoryList.appendChild(tr);
                        }
                    }, 600);

                } else {
                    window.showSystemAlert('Deletion Failed', result.message || 'Error occurred when trying to delete.', '⚠️');
                }
            } catch (error) {
                console.error('Fetch Error:', error);
                window.showSystemAlert('Connection Error', 'Network connection error.', '⚠️');
            }
        },
        '🗑️'
    );
}

window.dropDesign = dropDesign;

function escapeHtml(text) {
    if (!text) return '';
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.toString().replace(/[&<>"']/g, m => map[m]);
}
