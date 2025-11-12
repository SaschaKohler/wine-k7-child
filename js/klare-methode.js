/**
 * Wine K7 - Klare Methode Interactive Component
 * 
 * Handles the interactive step navigation for the KLARE method section
 * 
 * @package Wine_K7_Child
 * @version 1.0.0
 */

document.addEventListener('DOMContentLoaded', function() {
  // Klare Methode Step Interactivity
  const steps = document.querySelectorAll('.klare-step');
  const details = document.querySelectorAll('.klare-detail-module');
  
  // Exit if elements not found
  if (steps.length === 0 || details.length === 0) return;
  
  /**
   * Update step styling based on active state
   * @param {HTMLElement} step - The step element to update
   * @param {boolean} isActive - Whether the step should be active
   */
  function updateStepStyling(step, isActive) {
    const stepColor = step.getAttribute('data-color');
    const badge = step.querySelector('.step-badge');
    const icon = step.querySelector('svg');
    const indicator = step.querySelector('.step-indicator');
    
    if (isActive) {
      // Active state
      step.style.borderLeftColor = stepColor;
      step.style.background = 'rgba(255, 255, 255, 0.1)';
      step.style.transform = 'scale(1.02)';
      step.style.boxShadow = '0 10px 30px -10px rgba(0, 0, 0, 0.3)';
      
      // Badge gradient
      if (badge) {
        badge.style.background = `linear-gradient(135deg, ${stepColor}, ${stepColor}dd)`;
      }
      
      // Icon color
      if (icon) {
        icon.style.color = stepColor;
      }
      
      // Show indicator
      if (indicator) {
        indicator.style.opacity = '1';
      }
    } else {
      // Inactive state
      step.style.borderLeftColor = 'transparent';
      step.style.background = 'rgba(255, 255, 255, 0.05)';
      step.style.transform = 'scale(1)';
      step.style.boxShadow = 'none';
      
      // Badge gray
      if (badge) {
        badge.style.background = 'rgba(255, 255, 255, 0.1)';
      }
      
      // Icon gray
      if (icon) {
        icon.style.color = '#888';
      }
      
      // Hide indicator
      if (indicator) {
        indicator.style.opacity = '0';
      }
    }
  }
  
  /**
   * Show detail view for a specific step
   * @param {number} stepIndex - The index of the step to show
   */
  function showDetail(stepIndex) {
    // Hide all details
    details.forEach(detail => {
      detail.style.display = 'none';
      detail.style.opacity = '0';
    });
    
    // Show corresponding detail with fade-in
    if (details[stepIndex]) {
      details[stepIndex].style.display = 'block';
      
      // Update progress bar color to match step color
      const stepColor = steps[stepIndex].getAttribute('data-color');
      const progressBar = details[stepIndex].querySelector('.klare-detail div[style*="height: 100%"]');
      if (progressBar && stepColor) {
        progressBar.style.background = stepColor;
      }
      
      setTimeout(() => {
        details[stepIndex].style.opacity = '1';
        details[stepIndex].style.transition = 'opacity 0.3s ease';
      }, 10);
    }
  }
  
  // Initialize: Set first step as active on load
  if (steps[0]) {
    updateStepStyling(steps[0], true);
  }
  
  if (details[0]) {
    details[0].style.display = 'block';
    details[0].style.opacity = '1';
    
    // Set initial progress bar color
    const firstStepColor = steps[0].getAttribute('data-color');
    const firstProgressBar = details[0].querySelector('.klare-detail div[style*="height: 100%"]');
    if (firstProgressBar && firstStepColor) {
      firstProgressBar.style.background = firstStepColor;
    }
  }
  
  // Add click handlers to all steps
  steps.forEach((step) => {
    step.addEventListener('click', function() {
      const stepIndex = parseInt(this.getAttribute('data-step'));
      
      // Update all steps to inactive
      steps.forEach(s => {
        updateStepStyling(s, false);
      });
      
      // Activate clicked step
      updateStepStyling(this, true);
      
      // Show corresponding detail
      showDetail(stepIndex);
    });
    
    // Add keyboard support (Enter/Space)
    step.addEventListener('keydown', function(e) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        this.click();
      }
    });
    
    // Make focusable for accessibility
    step.setAttribute('tabindex', '0');
    step.setAttribute('role', 'button');
  });
  
  // Optional: Add keyboard navigation (Arrow keys)
  let currentStepIndex = 0;
  
  document.addEventListener('keydown', function(e) {
    // Only handle if we're focused on a step
    if (!document.activeElement.classList.contains('klare-step')) {
      return;
    }
    
    if (e.key === 'ArrowDown' || e.key === 'ArrowRight') {
      e.preventDefault();
      currentStepIndex = Math.min(currentStepIndex + 1, steps.length - 1);
      steps[currentStepIndex].focus();
      steps[currentStepIndex].click();
    } else if (e.key === 'ArrowUp' || e.key === 'ArrowLeft') {
      e.preventDefault();
      currentStepIndex = Math.max(currentStepIndex - 1, 0);
      steps[currentStepIndex].focus();
      steps[currentStepIndex].click();
    }
  });
});
