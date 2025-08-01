/**
 * Utility functions for handling progress bars and dynamic styling
 */

/**
 * Get the appropriate CSS class for progress width
 * @param percentage - The progress percentage (0-100)
 * @returns CSS class name for the progress width
 */
export function getProgressWidthClass(percentage: number): string {
  const clampedPercentage = Math.min(Math.max(percentage, 0), 100)
  const roundedPercentage = Math.round(clampedPercentage / 5) * 5
  return `progress-width-${roundedPercentage}`
}

/**
 * Get the appropriate CSS class for progress fill color based on percentage
 * @param percentage - The progress percentage (0-100)
 * @returns CSS class name for the progress fill color
 */
export function getProgressFillClass(percentage: number): string {
  if (percentage >= 100) {
    return 'progress-fill--completed'
  } else if (percentage >= 75) {
    return 'progress-fill--warning'
  } else if (percentage >= 50) {
    return 'progress-fill'
  } else {
    return 'progress-fill--danger'
  }
}

/**
 * Get the appropriate CSS class for chart bar height
 * @param value - The chart value
 * @param maxValue - The maximum value for scaling
 * @returns CSS class name for the chart bar height
 */
export function getChartBarHeightClass(value: number, maxValue: number): string {
  if (maxValue === 0) return 'chart-bar--small'
  
  const percentage = (value / maxValue) * 100
  const height = Math.round((percentage / 100) * 200) // Max height of 200px
  
  if (height <= 20) return 'chart-bar--small'
  if (height <= 40) return 'chart-bar--medium'
  if (height <= 60) return 'chart-bar--large'
  if (height <= 80) return 'chart-bar--xlarge'
  if (height <= 100) return 'chart-bar--xxlarge'
  if (height <= 120) return 'chart-bar--xxxlarge'
  if (height <= 140) return 'chart-bar--huge'
  if (height <= 160) return 'chart-bar--xhuge'
  if (height <= 180) return 'chart-bar--xxhuge'
  return 'chart-bar--xxxhuge'
}

/**
 * Get the appropriate CSS class for status badge
 * @param status - The campaign status
 * @returns CSS class name for the status badge
 */
export function getStatusBadgeClass(status: string): string {
  switch (status) {
    case 'active':
      return 'status-badge status-badge--active'
    case 'completed':
      return 'status-badge status-badge--completed'
    case 'draft':
      return 'status-badge status-badge--draft'
    case 'pending':
      return 'status-badge status-badge--pending'
    default:
      return 'status-badge status-badge--draft'
  }
}

/**
 * Get the appropriate CSS class for completion text
 * @param status - The campaign status
 * @param daysRemaining - Days remaining for the campaign
 * @returns CSS class name for the completion text
 */
export function getCompletionTextClass(status: string, daysRemaining: number): string {
  if (status === 'completed') {
    return 'completion-text completion-text--success'
  } else if (daysRemaining <= 0) {
    return 'completion-text completion-text--danger'
  } else if (daysRemaining <= 7) {
    return 'completion-text completion-text--warning'
  } else {
    return 'completion-text'
  }
} 