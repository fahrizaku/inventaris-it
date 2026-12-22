export type Role = 'admin' | 'teknisi'
export type DeviceType = 'komputer' | 'laptop' | 'printer' | 'router' | 'lainnya'
export type DeviceStatus = 'aktif' | 'rusak' | 'diperbaiki' | 'pensiun'
export type RepairStatus = 'dilaporkan' | 'dikerjakan' | 'selesai'

export interface User {
  id: number
  name: string
  email: string
  role: Role
}

export interface Repair {
  id: number
  problem: string
  action: string | null
  status: RepairStatus
  technician?: string
  device?: { id: number; code: string; name: string }
  reported_at: string
  finished_at: string | null
}

export interface Device {
  id: number
  code: string
  name: string
  type: DeviceType
  location: string
  status: DeviceStatus
  purchased_at: string | null
  notes: string | null
  repairs_count?: number
  repairs?: Repair[]
}

export interface Page<T> {
  data: T[]
  meta: { current_page: number; last_page: number; total: number }
}

export interface Dashboard {
  total: number
  by_status: Record<DeviceStatus, number>
  most_repaired: { id: number; code: string; name: string; repairs_count: number }[]
  recent_repairs: Repair[]
}

export const deviceTypes: DeviceType[] = ['komputer', 'laptop', 'printer', 'router', 'lainnya']
export const deviceStatuses: DeviceStatus[] = ['aktif', 'rusak', 'diperbaiki', 'pensiun']
