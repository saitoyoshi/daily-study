#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  int n,x,y;
  int tsum = 0;
  int asum = 0;
  scanf("%d", &n);
  for (int i = 0; i<n; i++) {
	scanf("%d %d", &x,&y);
	tsum += x;
	asum += y;
  }
  if (tsum > asum) {
	puts("Takahashi");
  } else if (tsum < asum) {
	puts("Aoki");
  } else {
	puts("Draw");
  }
  return 0;
}
