export function useDateFormatter() {
    const formatDateTime = (isoString) => {
        if (!isoString) {
            return '—';
        }
        try {
            const date = new Date(isoString);
            if (isNaN(date.getTime())) {
                return '—';
            }
            return new Intl.DateTimeFormat('en-US', {
                month: '2-digit',
                day: '2-digit',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true,
            }).format(date);
        } catch (e) {
            return '—';
        }
    };

    return {
        formatDateTime,
    };
}
