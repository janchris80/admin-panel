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
        console.log('CSRF token from meta tag:', token);

        // Fallback to form input
        if (!token) {
            const tokenInput = document.querySelector('input[name="_token"]');
            token = tokenInput ? tokenInput.value : '';
            console.log('CSRF token from form input:', token);
        }

        console.log('Final CSRF token:', token);
        return token;
    }

    /**
     * Setup CSRF header for all AJAX requests
     */
    setupCSRFHeader() {
        console.log('Setting up CSRF header with token:', this.csrfToken);
        if (this.csrfToken) {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': this.csrfToken
                }
            });
            console.log('CSRF header set successfully');
        } else {
            console.warn('No CSRF token found - CSRF protection will not work');
        }
    }

    /**
     * Convert jQuery Deferred to native Promise
     */
    _toPromise(jqXHR) {
        return new Promise((resolve, reject) => {
            jqXHR
                .done(resolve)
                .fail((xhr, status, error) => {
                    reject(new Error(error || status));
                });
        });
    }

    /**
     * Make GET request
     */
    get(url, data = {}) {
        const jqXHR = $.ajax({
            url: this.baseURL + url,
            method: 'GET',
            data: data,
            dataType: 'json'
        });
        return this._toPromise(jqXHR);
    }

    /**
     * Make POST request
     */
    post(url, data = {}) {
        const jqXHR = $.ajax({
            url: this.baseURL + url,
            method: 'POST',
            data: data,
            dataType: 'json'
        });
        return this._toPromise(jqXHR);
    }

    /**
     * Make PUT request
     */
    put(url, data = {}) {
        const jqXHR = $.ajax({
            url: this.baseURL + url,
            method: 'POST', // Use POST with _method for compatibility
            data: {...data, _method: 'PUT'},
            dataType: 'json'
        });
        return this._toPromise(jqXHR);
    }

    /**
     * Make DELETE request
     */
    delete(url, data = {}) {
        const jqXHR = $.ajax({
            url: this.baseURL + url,
            method: 'POST', // Use POST with _method for compatibility
            data: {...data, _method: 'DELETE'},
            dataType: 'json'
        });
        return this._toPromise(jqXHR);
    }

    /**
     * Make PATCH request
     */
    patch(url, data = {}) {
        const jqXHR = $.ajax({
            url: this.baseURL + url,
            method: 'POST', // Use POST with _method for compatibility
            data: {...data, _method: 'PATCH'},
            dataType: 'json'
        });
        return this._toPromise(jqXHR);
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