interface RoleState {
  name: string
  display_name: string
  permissions: string[]
}

export interface UserState {
  id: number
  name: string
  profile_photo_url: string
  username: string
  email: string
  branch_id: null | number
  role: RoleState
  assigned_to_branch: boolean
}

export interface AuthState {
  user: UserState | null
  token: string | null
}
