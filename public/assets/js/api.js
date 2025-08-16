/**
 * API Helper for AJAX requests with CSRF protection
 */
class API {
    constructor() {
        this.baseURL = '';
        this.csrfToken = this.getCSRFToken();
        this.setupCSRFHeader();
    }

    /**
     * Get CSRF token from meta tag or form
     */
    getCSRFToken() {
        // Try to get from meta tag first
        let token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        // Fallback to form input
        if (!token) {
            const tokenInput = document.querySelector('input[name="_token"]');
            token = tokenInput ? tokenInput.value : '';
        }

        return token;
    }

    /**
     * Setup CSRF header for all AJAX requests
     */
    setupCSRFHeader() {
        if (this.csrfToken) {
            // Set default header for all AJAX requests
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': this.csrfToken
                }
            });
        }
    }

    /**
     * Make GET request
     */
    get(url, data = {}) {
        return $.ajax({
            url: this.baseURL + url,
            method: 'GET',
            data: data,
            dataType: 'json'
        });
    }

    /**
     * Make POST request
     */
    post(url, data = {}) {
        return $.ajax({
            url: this.baseURL + url,
            method: 'POST',
            data: data,
            dataType: 'json'
        });
    }

    /**
     * Make PUT request
     */
    put(url, data = {}) {
        return $.ajax({
            url: this.baseURL + url,
            method: 'POST', // Use POST with _method for compatibility
            data: {...data, _method: 'PUT'},
            dataType: 'json'
        });
    }

    /**
     * Make DELETE request
     */
    delete(url, data = {}) {
        return $.ajax({
            url: this.baseURL + url,
            method: 'POST', // Use POST with _method for compatibility
            data: {...data, _method: 'DELETE'},
            dataType: 'json'
        });
    }

    /**
     * Make PATCH request
     */
    patch(url, data = {}) {
        return $.ajax({
            url: this.baseURL + url,
            method: 'POST', // Use POST with _method for compatibility
            data: {...data, _method: 'PATCH'},
            dataType: 'json'
        });
    }

    /**
     * Handle API response
     */
    handleResponse(response, successCallback = null, errorCallback = null) {
        if (response.success) {
            if (successCallback) {
                successCallback(response.data, response.message);
            }
            return response.data;
        } else {
            if (errorCallback) {
                errorCallback(response.message, response.errors);
            } else {
                this.showError(response.message, response.errors);
            }
            return null;
        }
    }

    /**
     * Show success notification
     */
    showSuccess(message, title = 'Success') {
        // Use existing notification system if available
        if (typeof showNotification === 'function') {
            showNotification('success', message);
        } else {
            alert(message);
        }
    }

    /**
     * Show error notification
     */
    showError(message, errors = []) {
        let errorMessage = message;

        if (errors && Object.keys(errors).length > 0) {
            errorMessage += '\n\n';
            Object.entries(errors).forEach(([field, fieldErrors]) => {
                if (Array.isArray(fieldErrors)) {
                    fieldErrors.forEach(error => {
                        errorMessage += `• ${error}\n`;
                    });
                } else {
                    errorMessage += `• ${fieldErrors}\n`;
                }
            });
        }

        // Use existing notification system if available
        if (typeof showNotification === 'function') {
            showNotification('error', errorMessage);
        } else {
            alert(errorMessage);
        }
    }

    /**
     * Show loading state
     */
    showLoading(element, text = 'Loading...') {
        if (element) {
            element.disabled = true;
            element.innerHTML = `<i class="fas fa-spinner fa-spin"></i> ${text}`;
        }
    }

    /**
     * Hide loading state
     */
    hideLoading(element, originalText) {
        if (element) {
            element.disabled = false;
            element.innerHTML = originalText;
        }
    }

    /**
     * Confirm action
     */
    confirm(message, callback) {
        if (confirm(message)) {
            callback();
        }
    }

    /**
     * Format validation errors for display
     */
    formatValidationErrors(errors) {
        let formatted = '';
        Object.entries(errors).forEach(([field, fieldErrors]) => {
            if (Array.isArray(fieldErrors)) {
                fieldErrors.forEach(error => {
                    formatted += `<li>${error}</li>`;
                });
            } else {
                formatted += `<li>${fieldErrors}</li>`;
            }
        });
        return formatted;
    }
}

// Create global instance
window.api = new API();

// Example usage:
/*
// GET request
api.get('/api/users', { page: 1, limit: 10 })
    .then(response => {
        api.handleResponse(response, 
            (data) => console.log('Users:', data),
            (message, errors) => console.error('Error:', message)
        );
    });

// POST request
api.post('/api/users', {
    first_name: 'John',
    last_name: 'Doe',
    email: 'john@example.com'
}).then(response => {
    api.handleResponse(response,
        (data) => {
            api.showSuccess('User created successfully');
            // Refresh page or update UI
        },
        (message, errors) => {
            // Handle validation errors
            if (errors) {
                // Display field-specific errors
                Object.entries(errors).forEach(([field, fieldErrors]) => {
                    const fieldElement = document.querySelector(`[name="${field}"]`);
                    if (fieldElement) {
                        fieldElement.classList.add('border-red-500');
                        // Add error message below field
                    }
                });
            }
        }
    );
});

// DELETE with confirmation
api.confirm('Are you sure you want to delete this user?', () => {
    api.delete('/api/users/1')
        .then(response => {
            api.handleResponse(response,
                () => {
                    api.showSuccess('User deleted successfully');
                    // Remove from UI or refresh
                }
            );
        });
});
*/
