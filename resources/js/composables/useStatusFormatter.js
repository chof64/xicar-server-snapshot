export function useStatusFormatter() {

    const statusMap = {
        pending: 'Pending',
        're-approval': 'Re-Approval',
        approved: 'Approved',
        rejected: 'Rejected',
    };

    const severityMap = {
        pending: 'warn',
        're-approval': 'info',
        approved: 'success',
        rejected: 'danger',
    }

    return {
        statusMap,
        severityMap,
    }
}