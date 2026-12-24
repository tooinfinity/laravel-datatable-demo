import { ToggleGroup as ToggleGroupPrimitive, Toggle as TogglePrimitive } from "@ui-sdk/react/toggle"
import { cva, type VariantProps } from "class-variance-authority"
import * as React from "react"

import { cn } from "@/lib/utils"
import { toggleVariants } from "@/components/ui/toggle"

const toggleGroupVariants = cva(
  "group/toggle-group flex items-center rounded-md data-[variant=outline]:shadow-xs",
  {
    variants: {
      variant: {
        default: "",
        outline: "border border-input shadow-xs",
      },
      size: {
        default: "",
        sm: "",
        lg: "",
      },
    },
    defaultVariants: {
      variant: "default",
      size: "default",
    },
  }
)

interface ToggleGroupProps
  extends React.ComponentProps<typeof ToggleGroupPrimitive>,
    VariantProps<typeof toggleGroupVariants> {}

function ToggleGroup({
  className,
  variant,
  size,
  children,
  ...props
}: ToggleGroupProps) {
  return (
    <ToggleGroupPrimitive
      data-slot="toggle-group"
      data-variant={variant}
      data-size={size}
      className={cn(toggleGroupVariants({ variant, size, className }))}
      {...props}
    >
      {children}
    </ToggleGroupPrimitive>
  )
}

interface ToggleGroupItemProps
  extends React.ComponentProps<typeof TogglePrimitive>,
    VariantProps<typeof toggleVariants> {
  value: string
}

function ToggleGroupItem({
  className,
  variant,
  size,
  value,
  ...props
}: ToggleGroupItemProps) {
  return (
    <TogglePrimitive
      value={value}
      data-slot="toggle-group-item"
      data-variant={variant}
      data-size={size}
      className={cn(
        toggleVariants({ variant, size, className }),
        "min-w-0 shrink-0 rounded-none shadow-none focus:z-10 focus-visible:z-10 data-[variant=outline]:border-l-0 data-[variant=outline]:first:border-l"
      )}
      {...props}
    />
  )
}

export { ToggleGroup, ToggleGroupItem, toggleGroupVariants }
