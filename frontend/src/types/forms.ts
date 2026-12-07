export type FieldError = string | string[]

export type FormErrors<Field extends string> = Partial<Record<Field, FieldError>>
