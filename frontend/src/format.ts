export const capitalize = (text: string) => text.charAt(0).toUpperCase() + text.slice(1)

export const formatDate = (value: string | null) =>
  value ? new Intl.DateTimeFormat('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }).format(new Date(value)) : '-'
