export function useStatusFormatter() {
    const statusMap = {
        pending: 'Pending',
        're-approval': 'Re-Approval',
        approved: 'Approved',
        rejected: 'Rejected',
        suspended: 'Suspended',
        scheduled: 'Scheduled',
        in_progress: 'In Progress',
        completed: 'Completed',
        cancelled: 'Cancelled',
        no_driver_found: 'No Driver Found',
    };

    const severityMap = {
        pending: 'warn',
        're-approval': 'info',
        approved: 'success',
        rejected: 'danger',
        suspended: 'danger',
        scheduled: 'info',
        in_progress: 'warn',
        completed: 'success',
        cancelled: 'danger',
        no_driver_found: 'secondary',
    };

    return {
        statusMap,
        severityMap,
    };
}
